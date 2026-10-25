<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessInstagramCommentJob;
use App\Jobs\ProcessInstagramMessageJob;
use App\Models\WebhookEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class InstagramWebhookController extends Controller
{
    public function verify(Request $request): Response
    {
        $mode = $request->query('hub_mode') ?: $request->query('hub.mode');
        $verifyToken = $request->query('hub_verify_token') ?: $request->query('hub.verify_token');
        $challenge = $request->query('hub_challenge') ?: $request->query('hub.challenge');

        $expected = (string) config('instagram.webhook_verify_token');

        if ($mode === 'subscribe' && hash_equals($expected, (string) $verifyToken)) {
            return response((string) $challenge, 200, ['Content-Type' => 'text/plain']);
        }

        return response('Forbidden', 403);
    }

    public function handle(Request $request): Response
    {
        $payload = $request->json()->all();

        if (($payload['object'] ?? null) !== 'instagram') {
            return response('IGNORED', 200);
        }

        $receivedAt = now()->getTimestamp();

        foreach ($payload['entry'] ?? [] as $entry) {
            $accountId = (string) ($entry['id'] ?? '');

            foreach ($entry['changes'] ?? [] as $change) {
                if (($change['field'] ?? '') !== 'comments') {
                    continue;
                }

                $value = $change['value'] ?? [];
                $commentId = (string) ($value['id'] ?? '');
                $senderId = (string) ($value['from']['id'] ?? '');

                // Never react to our own comments (infinite-loop guard)
                if ($commentId === '' || $senderId === $accountId) {
                    continue;
                }

                if (config('instagram.store_raw_events')) {
                    try {
                        WebhookEvent::firstOrCreate(
                            ['event_hash' => hash('sha256', "comment:{$commentId}")],
                            [
                                'source' => 'meta',
                                'entry_id' => $accountId,
                                'event_type' => 'comment',
                                'payload' => $value,
                                'status' => 'received',
                                'received_at' => now(),
                            ]
                        );
                    } catch (\Throwable) {
                        // ignore duplicate key exceptions on storage
                    }
                }

                if (Cache::add("ig:lock:comment:{$commentId}", 1, now()->addHours(6))) {
                    ProcessInstagramCommentJob::dispatch($accountId, $value, $receivedAt)
                        ->onQueue('instagram-webhooks');
                }
            }

            foreach ($entry['messaging'] ?? [] as $event) {
                $senderId = (string) ($event['sender']['id'] ?? '');

                if ($senderId === $accountId || isset($event['message']['is_echo'])) {
                    continue;
                }

                $eventId = (string) ($event['message']['mid'] ?? $event['postback']['mid'] ?? '');
                $lockKey = $eventId !== '' ? "ig:lock:msg:{$eventId}" : null;

                if (config('instagram.store_raw_events') && $eventId !== '') {
                    try {
                        WebhookEvent::firstOrCreate(
                            ['event_hash' => hash('sha256', "message:{$eventId}")],
                            [
                                'source' => 'meta',
                                'entry_id' => $accountId,
                                'event_type' => 'message',
                                'payload' => $event,
                                'status' => 'received',
                                'received_at' => now(),
                            ]
                        );
                    } catch (\Throwable) {
                        // ignore duplicate
                    }
                }

                if ($lockKey === null || Cache::add($lockKey, 1, now()->addHours(6))) {
                    ProcessInstagramMessageJob::dispatch($accountId, $event, $receivedAt)
                        ->onQueue('instagram-webhooks');
                }
            }
        }

        return response('EVENT_RECEIVED', 200);
    }
}
