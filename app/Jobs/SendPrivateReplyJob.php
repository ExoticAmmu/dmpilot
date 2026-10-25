<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\AutomationStatus;
use App\Enums\LogStatus;
use App\Jobs\Concerns\HandlesMetaErrors;
use App\Models\AutomationLog;
use App\Services\Instagram\InstagramGraphService;
use App\Services\Instagram\MessageBuilder;
use App\Services\StatsRecorder;
use DateTimeInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;

class SendPrivateReplyJob implements ShouldQueue
{
    use Dispatchable, HandlesMetaErrors, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 0;            // unlimited attempts (release() consumes attempts)...

    public int $maxExceptions = 3;    // ...but only 3 real failures

    public int $timeout = 30;

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [30, 120, 600];
    }

    public function retryUntil(): DateTimeInterface
    {
        return now()->addDays((int) config('instagram.limits.private_reply_window_days', 7))->subHour();
    }

    public function middleware(): array
    {
        return [(new WithoutOverlapping("send-pr:{$this->logId}"))->releaseAfter(10)->expireAfter(60)];
    }

    public function __construct(
        public int $logId
    ) {}

    public function handle(InstagramGraphService $graph, MessageBuilder $builder, StatsRecorder $stats): void
    {
        $log = AutomationLog::with(['automation', 'instagramAccount.workspace'])->find($this->logId);

        if (! $log || $log->dm_sent || $log->status === LogStatus::Skipped) {
            return;
        }

        $account = $log->instagramAccount;
        $automation = $log->automation;
        $workspace = $account?->workspace;

        if (! $account || ! $workspace || ! $account->is_active || $account->needs_reauth || $automation->status !== AutomationStatus::Active) {
            $log->update(['status' => LogStatus::Skipped, 'skip_reason' => 'account_or_automation_inactive']);

            return;
        }

        if ($log->triggered_at->lt(now()->subDays((int) config('instagram.limits.private_reply_window_days', 7)))) {
            $log->update(['status' => LogStatus::Skipped, 'skip_reason' => 'window_expired']);

            return;
        }

        // Atomic plan quota. Reserve once, refund on permanent failure.
        if (! $log->quota_reserved) {
            if (! $workspace->reserveDm()) {
                $log->update(['status' => LogStatus::Skipped, 'skip_reason' => 'quota_exceeded']);

                return;
            }
            $log->update(['quota_reserved' => true]);
        }

        $payload = $automation->require_follow && ! empty($automation->follow_gate_payload)
            ? $automation->follow_gate_payload
            : ($automation->dm_payload ?? []);

        try {
            $response = $graph->sendPrivateReply($account, (string) $log->comment_id, $builder->build($payload, $automation, $log));
        } catch (\Throwable $e) {
            $this->handleMeta($e, $account, $log, 'dm');

            return;
        }

        $log->update([
            'status' => LogStatus::Sent,
            'dm_sent' => true,
            'dm_sent_at' => now(),
            'meta_message_id' => $response['message_id'] ?? null,
            'error_code' => null,
            'error_message' => null,
        ]);

        $automation->increment('dms_sent_count');
        $stats->incr($automation->id, 'dms_sent');

        // Public reply only AFTER the DM succeeded
        if ($automation->reply_to_comment && ! empty($automation->comment_reply_variations) && ! $log->comment_replied) {
            [$min, $max] = config('instagram.limits.public_reply_delay', [10, 90]);
            SendPublicReplyJob::dispatch($log->id)
                ->delay(now()->addSeconds(random_int($min, $max)))
                ->onQueue('instagram-outbound');
        }
    }
}
