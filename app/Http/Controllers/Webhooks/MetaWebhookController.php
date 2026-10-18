<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessMetaWebhook;
use App\Models\WebhookEvent;
use App\Services\SettingsService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class MetaWebhookController extends Controller
{
    public function __construct(
        protected SettingsService $settings
    ) {}

    /**
     * Handle Meta Webhook Hub Challenge verification (GET /webhooks/meta).
     */
    public function verify(Request $request): Response
    {
        $mode = $request->query('hub_mode') ?: $request->query('hub.mode');
        $verifyToken = $request->query('hub_verify_token') ?: $request->query('hub.verify_token');
        $challenge = $request->query('hub_challenge') ?: $request->query('hub.challenge');

        $expectedToken = $this->settings->get('instagram_webhook_verify_token')
            ?: Config::get('services.instagram.verify_token', 'dmpilot_meta_webhook_secret_verify_token');

        if ($mode === 'subscribe' && $verifyToken === $expectedToken) {
            return response((string) $challenge, 200, ['Content-Type' => 'text/plain']);
        }

        Log::warning('Meta webhook hub verification rejected: Token mismatch or invalid mode', [
            'mode' => $mode,
            'token_provided' => $verifyToken,
        ]);

        return response('Forbidden', 403);
    }

    /**
     * Handle inbound webhook event payloads from Meta (POST /webhooks/meta).
     */
    public function receive(Request $request): Response
    {
        $rawBody = (string) $request->getContent();
        $signatureHeader = (string) $request->header('X-Hub-Signature-256', '');

        $appSecret = (string) ($this->settings->get('instagram_client_secret')
            ?: Config::get('services.instagram.client_secret', ''));

        // Verify X-Hub-Signature-256 HMAC
        $signatureValid = false;
        if (! empty($signatureHeader) && ! empty($appSecret)) {
            $expectedSignature = 'sha256='.hash_hmac('sha256', $rawBody, $appSecret);
            $signatureValid = hash_equals($expectedSignature, $signatureHeader);
        }

        $eventHash = hash('sha256', $rawBody);
        $payload = json_decode($rawBody, true) ?: [];
        $entry = $payload['entry'][0] ?? [];
        $entryId = (string) ($entry['id'] ?? null);

        // If signature is invalid, record failed event and reject with 403 per Section 6.4
        if (! $signatureValid && ! empty($appSecret)) {
            WebhookEvent::query()->firstOrCreate(
                [
                    'source' => 'meta',
                    'event_hash' => $eventHash,
                ],
                [
                    'entry_id' => $entryId,
                    'event_type' => 'inbound_meta',
                    'payload' => $payload,
                    'signature_valid' => false,
                    'status' => 'failed',
                    'error' => 'Invalid X-Hub-Signature-256 HMAC signature',
                    'received_at' => now(),
                ]
            );

            return response('Forbidden: Signature mismatch', 403);
        }

        // Idempotent ingest: store raw payload first
        $webhookEvent = WebhookEvent::query()->firstOrCreate(
            [
                'source' => 'meta',
                'event_hash' => $eventHash,
            ],
            [
                'entry_id' => $entryId,
                'event_type' => 'inbound_meta',
                'payload' => $payload,
                'signature_valid' => true,
                'status' => 'received',
                'received_at' => now(),
            ]
        );

        // Dispatch async background processor on the webhooks queue
        ProcessMetaWebhook::dispatch($webhookEvent->id)->onQueue('webhooks');

        return response('EVENT_RECEIVED', 200, ['Content-Type' => 'text/plain']);
    }
}
