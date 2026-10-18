<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessMetaWebhook;
use App\Models\InstagramAccount;
use App\Models\WebhookEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InstagramSimulatorController extends Controller
{
    /**
     * Simulate an inbound Instagram DM or comment for local development and flow testing.
     */
    public function simulate(Request $request): JsonResponse
    {
        $request->validate([
            'instagram_account_id' => ['required', 'exists:instagram_accounts,id'],
            'type' => ['required', 'in:message,comment'],
            'sender_id' => ['nullable', 'string'],
            'sender_username' => ['nullable', 'string'],
            'text' => ['required', 'string'],
        ]);

        $workspace = $request->user()->currentWorkspace();
        $account = InstagramAccount::where('workspace_id', $workspace?->id)
            ->findOrFail($request->instagram_account_id);

        $senderIgsid = $request->sender_id ?: 'sim_user_'.rand(100000, 999999);
        $senderUsername = $request->sender_username ?: 'creator_fan_'.rand(100, 999);
        $accountEntryId = $account->ig_user_id ?: $account->instagram_business_id;

        $mid = 'mid_sim_'.Str::random(16);

        if ($request->type === 'message') {
            $payload = [
                'object' => 'instagram',
                'entry' => [
                    [
                        'id' => $accountEntryId,
                        'time' => now()->timestamp,
                        'messaging' => [
                            [
                                'sender' => ['id' => $senderIgsid],
                                'recipient' => ['id' => $accountEntryId],
                                'timestamp' => now()->timestamp,
                                'message' => [
                                    'mid' => $mid,
                                    'text' => $request->text,
                                ],
                            ],
                        ],
                    ],
                ],
            ];
        } else {
            $commentId = 'sim_comment_'.Str::random(12);
            $payload = [
                'object' => 'instagram',
                'entry' => [
                    [
                        'id' => $accountEntryId,
                        'time' => now()->timestamp,
                        'changes' => [
                            [
                                'field' => 'comments',
                                'value' => [
                                    'id' => $commentId,
                                    'text' => $request->text,
                                    'from' => [
                                        'id' => $senderIgsid,
                                        'username' => $senderUsername,
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ];
        }

        $rawJson = json_encode($payload, JSON_THROW_ON_ERROR);
        $eventHash = hash('sha256', $rawJson);

        $webhookEvent = WebhookEvent::query()->create([
            'source' => 'simulator',
            'event_hash' => $eventHash,
            'entry_id' => $accountEntryId,
            'event_type' => 'simulated_'.$request->type,
            'payload' => $payload,
            'signature_valid' => true,
            'status' => 'received',
            'received_at' => now(),
        ]);

        // Process immediately synchronously for instant feedback in simulator UI
        app(ProcessMetaWebhook::class, ['webhookEventId' => $webhookEvent->id])->handle();

        return response()->json([
            'success' => true,
            'message' => 'Simulated event processed successfully!',
            'webhook_event_id' => $webhookEvent->id,
            'contact_igsid' => $senderIgsid,
        ]);
    }
}
