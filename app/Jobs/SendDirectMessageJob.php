<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\LogStatus;
use App\Jobs\Concerns\HandlesMetaErrors;
use App\Models\Automation;
use App\Models\AutomationLog;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Services\Instagram\InstagramGraphService;
use App\Services\Instagram\MessageBuilder;
use App\Services\SendSlotAllocator;
use DateTimeInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendDirectMessageJob implements ShouldQueue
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
        return [15, 60, 300];
    }

    public function retryUntil(): DateTimeInterface
    {
        return now()->addHours(2);
    }

    public function __construct(
        public int $accountId,
        public int $contactId,
        public int $automationId,
        public array $payload,
        public ?int $logId = null,
        public bool $countsAsDelivery = false,
    ) {}

    public function handle(InstagramGraphService $graph, MessageBuilder $builder, SendSlotAllocator $slots): void
    {
        $account = InstagramAccount::with('workspace')->find($this->accountId);
        $contact = InstagramContact::find($this->contactId);
        $automation = Automation::find($this->automationId);

        if (! $account || ! $contact || ! $automation || $account->needs_reauth || $contact->opted_out) {
            return;
        }

        // 24-hour messaging window
        $window = (int) config('instagram.limits.messaging_window_hours', 24);
        if (! $contact->last_interaction_at || $contact->last_interaction_at->lt(now()->subHours($window))) {
            if ($this->logId) {
                AutomationLog::whereKey($this->logId)->update([
                    'status' => LogStatus::Skipped,
                    'skip_reason' => 'window_closed',
                ]);
            }

            return;
        }

        $delay = $slots->allocate('dm', (string) $account->ig_user_id, (int) config('instagram.limits.private_replies_per_hour', 600));
        if ($delay > 5) {
            $this->release($delay);

            return;
        }

        $log = $this->logId ? AutomationLog::find($this->logId) : null;

        try {
            $graph->sendDirectMessage($account, $contact->igsid, $builder->build($this->payload, $automation, $log));
        } catch (\Throwable $e) {
            if ($log) {
                $this->handleMeta($e, $account, $log, 'dm');
            } else {
                throw $e;
            }

            return;
        }

        if ($this->countsAsDelivery && $log) {
            $log->update([
                'status' => LogStatus::Sent,
                'dm_sent' => true,
                'dm_sent_at' => now(),
            ]);
        }
    }
}
