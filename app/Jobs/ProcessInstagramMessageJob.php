<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\LogStatus;
use App\Models\AutomationLog;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Services\AutomationMatcher;
use App\Services\FlowEngine;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessInstagramMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 30;

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [5, 30];
    }

    public function __construct(
        public string $igAccountId,
        public array $event,
        public int $receivedAt
    ) {}

    public function handle(AutomationMatcher $matcher, FlowEngine $flow): void
    {
        $account = InstagramAccount::with('workspace')
            ->where(function ($q) {
                $q->where('ig_user_id', $this->igAccountId)
                    ->orWhere('ig_scoped_id', $this->igAccountId);
            })
            ->where('is_active', true)
            ->where('needs_reauth', false)
            ->first();

        if (! $account) {
            return;
        }

        $igsid = (string) ($this->event['sender']['id'] ?? '');
        $message = $this->event['message'] ?? [];
        $postback = $this->event['postback'] ?? null;
        $mid = (string) ($message['mid'] ?? $postback['mid'] ?? '');
        $text = trim((string) ($message['text'] ?? ''));

        $contact = InstagramContact::firstOrCreate(
            [
                'instagram_account_id' => $account->id,
                'igsid' => $igsid,
            ],
            [
                'workspace_id' => $account->workspace_id,
            ]
        );

        $contact->update(['last_interaction_at' => now()]);

        // 1. Opt-out check
        if (in_array(mb_strtoupper($text), ['STOP', 'UNSUBSCRIBE'], true)) {
            $contact->update([
                'opted_out' => true,
                'opted_out_at' => now(),
                'awaiting' => null,
            ]);

            return;
        }

        // 2. Quick reply or postback -> flow step
        $payload = $message['quick_reply']['payload'] ?? $postback['payload'] ?? null;
        if ($payload && preg_match('/^AUTO:(\d+):([A-Z_]+)$/', $payload, $m)) {
            $flow->handleAction($account, $contact, (int) $m[1], $m[2]);

            return;
        }

        // 3. Waiting for an email / phone
        if ($contact->awaiting && $contact->awaiting_expires_at?->isFuture() && $text !== '') {
            $flow->handleAnswer($account, $contact, $text);

            return;
        }

        // 4. Triggers: story reply, story mention, DM keyword
        $isStoryReply = isset($message['reply_to']['story']);
        $isStoryMention = collect($message['attachments'] ?? [])->contains(fn ($a) => ($a['type'] ?? '') === 'story_mention');

        $triggerType = match (true) {
            $isStoryMention => 'story_mention',
            $isStoryReply => 'story_reply',
            default => 'dm_keyword',
        };

        $mediaId = $message['reply_to']['story']['id'] ?? null;
        $automation = $matcher->firstMatch($matcher->activeFor($account), $triggerType, $mediaId, $text);

        if (! $automation) {
            return;
        }

        $automation->increment('triggers_count');

        try {
            $log = AutomationLog::create([
                'automation_id' => $automation->id,
                'instagram_account_id' => $account->id,
                'contact_id' => $contact->id,
                'message_mid' => $mid ?: null,
                'recipient_ig_id' => $igsid,
                'trigger_text' => mb_substr($text, 0, 1000),
                'triggered_at' => now()->setTimestamp($this->receivedAt),
                'status' => LogStatus::Queued,
            ]);
        } catch (UniqueConstraintViolationException) {
            return;
        }

        $flow->start($account, $contact, $automation, $log);
    }
}
