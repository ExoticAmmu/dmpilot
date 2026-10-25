<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\ProcessInstagramCommentJob;
use App\Jobs\ProcessInstagramMessageJob;
use App\Models\WebhookEvent;
use Illuminate\Console\Command;

class ReplayWebhookEvent extends Command
{
    protected $signature = 'instagram:replay-event {id : The ID of the webhook event to replay}';

    protected $description = 'Re-dispatch a stored raw webhook event for debugging or incident recovery';

    public function handle(): int
    {
        $id = $this->argument('id');
        $event = WebhookEvent::find($id);

        if (! $event) {
            $this->error("Webhook event with ID #{$id} not found.");

            return self::FAILURE;
        }

        $accountId = (string) ($event->entry_id ?? '');
        $payload = $event->payload ?? [];
        $receivedAt = $event->received_at ? $event->received_at->getTimestamp() : now()->getTimestamp();

        if ($event->event_type === 'comment') {
            ProcessInstagramCommentJob::dispatch($accountId, $payload, $receivedAt)
                ->onQueue('instagram-webhooks');
            $this->info("Dispatched ProcessInstagramCommentJob for event #{$id}");
        } elseif ($event->event_type === 'message') {
            ProcessInstagramMessageJob::dispatch($accountId, $payload, $receivedAt)
                ->onQueue('instagram-webhooks');
            $this->info("Dispatched ProcessInstagramMessageJob for event #{$id}");
        } else {
            $this->warn("Unknown event type '{$event->event_type}' for event #{$id}. Cannot replay.");

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
