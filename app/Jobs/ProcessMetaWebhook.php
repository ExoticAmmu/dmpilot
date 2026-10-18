<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Conversation;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Models\Message;
use App\Models\WebhookEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProcessMetaWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 5;

    public function __construct(
        public int $webhookEventId
    ) {}

    /**
     * Execute the webhook processing job.
     */
    public function handle(): void
    {
        $event = WebhookEvent::find($this->webhookEventId);

        if (! $event || $event->status === 'processed') {
            return;
        }

        try {
            $payload = $event->payload;
            $entries = $payload['entry'] ?? [];

            foreach ($entries as $entry) {
                $this->processEntry($entry);
            }

            $event->update([
                'status' => 'processed',
                'processed_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to process Meta webhook event: '.$e->getMessage(), [
                'event_id' => $event->id,
                'trace' => $e->getTraceAsString(),
            ]);

            $event->update([
                'status' => 'failed',
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Process an individual Meta webhook entry.
     *
     * @param  array<string, mixed>  $entry
     */
    protected function processEntry(array $entry): void
    {
        $entryId = (string) ($entry['id'] ?? '');

        // Resolve the target InstagramAccount by entry ID
        $account = InstagramAccount::query()
            ->where('instagram_business_id', $entryId)
            ->orWhere('ig_user_id', $entryId)
            ->orWhere('facebook_page_id', $entryId)
            ->first();

        if (! $account) {
            Log::info("Instagram account not found for webhook entry ID: [{$entryId}]");

            return;
        }

        $account->update(['last_webhook_at' => now()]);

        // Process direct messaging events
        if (! empty($entry['messaging']) && is_array($entry['messaging'])) {
            foreach ($entry['messaging'] as $messagingItem) {
                $this->processMessagingItem($account, $messagingItem);
            }
        }

        // Process comments and mentions changes
        if (! empty($entry['changes']) && is_array($entry['changes'])) {
            foreach ($entry['changes'] as $changeItem) {
                $this->processChangeItem($account, $changeItem);
            }
        }
    }

    /**
     * Process an individual messaging event (DM, Story reply, echo, etc.).
     *
     * @param  array<string, mixed>  $item
     */
    protected function processMessagingItem(InstagramAccount $account, array $item): void
    {
        $senderId = (string) ($item['sender']['id'] ?? '');
        $recipientId = (string) ($item['recipient']['id'] ?? '');

        // Check if this is an echo (outbound message sent by account or page)
        $isEcho = ! empty($item['message']['is_echo'])
            || $senderId === $account->ig_user_id
            || $senderId === $account->instagram_business_id;

        if ($isEcho) {
            // Handle native-app takeover: pause automation for contact if sent from Instagram app
            $contactId = $recipientId;
            $this->handleNativeAppEcho($account, $contactId);

            return;
        }

        $contactIgsid = $senderId;
        $messageData = $item['message'] ?? [];
        $mid = $messageData['mid'] ?? null;
        $text = $messageData['text'] ?? null;
        $attachments = $messageData['attachments'] ?? [];

        $mediaType = null;
        $mediaUrl = null;
        if (! empty($attachments[0])) {
            $mediaType = $attachments[0]['type'] ?? null;
            $mediaUrl = $attachments[0]['payload']['url'] ?? null;
        }

        DB::transaction(function () use ($account, $contactIgsid, $mid, $text, $mediaType, $mediaUrl) {
            // 1. Resolve or create Contact
            $contact = InstagramContact::query()->firstOrCreate(
                [
                    'workspace_id' => $account->workspace_id,
                    'instagram_account_id' => $account->id,
                    'igsid' => $contactIgsid,
                ],
                [
                    'last_interaction_type' => 'direct_message',
                    'subscription_status' => 'subscribed',
                    'opt_in_source' => 'dm',
                ]
            );

            $contact->update([
                'last_interaction_at' => now(),
                'last_user_message_at' => now(),
                'last_interaction_type' => 'direct_message',
            ]);

            // 2. Resolve or create Conversation
            $conversation = Conversation::query()->firstOrCreate(
                [
                    'workspace_id' => $account->workspace_id,
                    'instagram_account_id' => $account->id,
                    'contact_id' => $contact->id,
                ],
                [
                    'status' => 'open',
                ]
            );

            $conversation->update([
                'last_message_preview' => Str::limit($text ?: ($mediaType ? "[{$mediaType}]" : 'Attachment'), 100),
                'last_message_at' => now(),
                'unread_count' => $conversation->unread_count + 1,
            ]);

            // 3. Persist Message with Idempotency Guard
            if ($mid) {
                $alreadyExists = Message::query()->where('meta_message_id', $mid)->exists();
                if ($alreadyExists) {
                    return;
                }
            }

            Message::query()->create([
                'workspace_id' => $account->workspace_id,
                'conversation_id' => $conversation->id,
                'instagram_account_id' => $account->id,
                'contact_id' => $contact->id,
                'meta_message_id' => $mid,
                'direction' => 'inbound',
                'sender_type' => 'contact',
                'text' => $text,
                'media_type' => $mediaType,
                'media_url' => $mediaUrl,
                'status' => 'delivered',
                'sent_at' => now(),
            ]);
        });
    }

    /**
     * Process changes (comments, mentions).
     *
     * @param  array<string, mixed>  $item
     */
    protected function processChangeItem(InstagramAccount $account, array $item): void
    {
        $field = $item['field'] ?? '';
        $value = $item['value'] ?? [];

        if ($field === 'comments') {
            $fromUser = $value['from'] ?? [];
            $fromId = (string) ($fromUser['id'] ?? '');

            if ($fromId && $fromId !== $account->ig_user_id) {
                InstagramContact::query()->updateOrCreate(
                    [
                        'workspace_id' => $account->workspace_id,
                        'instagram_account_id' => $account->id,
                        'igsid' => $fromId,
                    ],
                    [
                        'username' => $fromUser['username'] ?? null,
                        'last_interaction_at' => now(),
                        'last_interaction_type' => 'comment',
                    ]
                );
            }
        }
    }

    /**
     * Handle native-app takeover when human responds via native Instagram app (Section 6.4 & 6.9).
     */
    protected function handleNativeAppEcho(InstagramAccount $account, string $contactIgsid): void
    {
        $contact = InstagramContact::query()
            ->where('instagram_account_id', $account->id)
            ->where('igsid', $contactIgsid)
            ->first();

        if ($contact) {
            $conversation = Conversation::query()
                ->where('instagram_account_id', $account->id)
                ->where('contact_id', $contact->id)
                ->first();

            if ($conversation) {
                $conversation->update([
                    'handoff_until' => now()->addHours(24),
                    'status' => 'open',
                ]);
            }
        }
    }
}
