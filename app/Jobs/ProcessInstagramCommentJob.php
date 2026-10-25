<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\LogStatus;
use App\Models\AutomationLog;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Services\AutomationMatcher;
use App\Services\SendSlotAllocator;
use App\Services\StatsRecorder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessInstagramCommentJob implements ShouldQueue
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
        public array $comment,
        public int $receivedAt
    ) {}

    public function handle(AutomationMatcher $matcher, SendSlotAllocator $slots, StatsRecorder $stats): void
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

        $commentId = (string) ($this->comment['id'] ?? '');
        $mediaId = (string) ($this->comment['media']['id'] ?? '');
        $text = trim((string) ($this->comment['text'] ?? ''));
        $igsid = (string) ($this->comment['from']['id'] ?? '');
        $username = (string) ($this->comment['from']['username'] ?? '');
        $isReply = ! empty($this->comment['parent_id']);

        $automation = $matcher->firstMatch($matcher->activeFor($account), 'comment', $mediaId, $text, $isReply);

        if (! $automation) {
            return;
        }

        $automation->increment('triggers_count');
        $stats->incr($automation->id, 'triggers');

        $contact = InstagramContact::firstOrCreate(
            [
                'instagram_account_id' => $account->id,
                'igsid' => $igsid,
            ],
            [
                'workspace_id' => $account->workspace_id,
                'username' => $username,
            ]
        );

        $base = [
            'automation_id' => $automation->id,
            'contact_id' => $contact->id,
            'recipient_ig_id' => $igsid,
            'recipient_username' => $username,
            'trigger_text' => mb_substr($text, 0, 1000),
            'triggered_at' => now()->setTimestamp($this->receivedAt),
        ];

        // Per-user dedupe
        if (! $automation->allow_repeat || $automation->repeat_cooldown_hours) {
            $query = AutomationLog::where('automation_id', $automation->id)
                ->where('recipient_ig_id', $igsid)
                ->whereIn('status', [LogStatus::Scheduled->value, LogStatus::Sent->value]);

            if ($automation->allow_repeat && $automation->repeat_cooldown_hours) {
                $query->where('created_at', '>=', now()->subHours($automation->repeat_cooldown_hours));
            }

            if ($query->exists()) {
                $this->recordSkip($account, $commentId, $base, 'duplicate_user');

                return;
            }
        }

        if ($contact->opted_out) {
            $this->recordSkip($account, $commentId, $base, 'opted_out');

            return;
        }

        try {
            $log = AutomationLog::create($base + [
                'instagram_account_id' => $account->id,
                'comment_id' => $commentId,
                'status' => LogStatus::Queued,
            ]);
        } catch (UniqueConstraintViolationException) {
            return; // webhook retry: this comment is already being handled
        }

        $delay = $slots->allocate('dm', (string) $account->ig_user_id, (int) config('instagram.limits.private_replies_per_hour', 600));
        $windowSeconds = (int) config('instagram.limits.private_reply_window_days', 7) * 86400 - 3600; // 1h margin

        if ($delay > $windowSeconds) {
            $log->update([
                'status' => LogStatus::Skipped,
                'skip_reason' => 'window_expired',
            ]);

            return;
        }

        $log->update([
            'status' => LogStatus::Scheduled,
            'scheduled_for' => now()->addSeconds($delay),
        ]);

        SendPrivateReplyJob::dispatch($log->id)
            ->delay(now()->addSeconds($delay))
            ->onQueue('instagram-outbound');
    }

    private function recordSkip(InstagramAccount $account, string $commentId, array $base, string $reason): void
    {
        try {
            AutomationLog::create($base + [
                'instagram_account_id' => $account->id,
                'comment_id' => $commentId,
                'status' => LogStatus::Skipped,
                'skip_reason' => $reason,
            ]);
        } catch (UniqueConstraintViolationException) {
            // already recorded
        }
    }
}
