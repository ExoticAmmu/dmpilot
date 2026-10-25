<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\ApiErrorKind;
use App\Jobs\Concerns\HandlesMetaErrors;
use App\Models\AutomationLog;
use App\Services\Instagram\InstagramGraphService;
use App\Services\Instagram\MetaApiException;
use App\Services\SendSlotAllocator;
use App\Services\StatsRecorder;
use DateTimeInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPublicReplyJob implements ShouldQueue
{
    use Dispatchable, HandlesMetaErrors, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 0;

    public int $maxExceptions = 3;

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
        return now()->addDay();
    }

    public function __construct(
        public int $logId
    ) {}

    public function handle(InstagramGraphService $graph, SendSlotAllocator $slots, StatsRecorder $stats): void
    {
        $log = AutomationLog::with(['automation', 'instagramAccount'])->find($this->logId);

        if (! $log || $log->comment_replied || ! $log->dm_sent) {
            return;
        }

        $account = $log->instagramAccount;

        if (! $account) {
            return;
        }

        // Honor the comment bucket: if the next slot is far away, release with delay
        $delay = $slots->allocate('comment', (string) $account->ig_user_id, (int) config('instagram.limits.comment_replies_per_hour', 600));
        if ($delay > 5) {
            $this->release($delay);

            return;
        }

        $variations = $log->automation->comment_reply_variations ?? [];
        if (empty($variations)) {
            return;
        }

        $text = collect($variations)->random();
        $mention = $log->recipient_username ? "@{$log->recipient_username} " : '';

        try {
            $graph->replyToComment($account, (string) $log->comment_id, $mention.$text);
        } catch (\Throwable $e) {
            if ($e instanceof MetaApiException) {
                if ($e->kind() === ApiErrorKind::RateLimit) {
                    $slots->pushBack('comment', (string) $account->ig_user_id, 900);
                    $this->release(900 + random_int(1, 60));

                    return;
                }
                if ($e->kind() !== ApiErrorKind::Transient) {
                    return; // permanent: comment deleted, comments disabled...
                }
            }
            throw $e;
        }

        $log->update(['comment_replied' => true]);
        $stats->incr($log->automation_id, 'comment_replies');
    }
}
