<?php

declare(strict_types=1);

namespace App\Jobs\Concerns;

use App\Enums\ApiErrorKind;
use App\Enums\LogStatus;
use App\Models\AutomationLog;
use App\Models\InstagramAccount;
use App\Services\Instagram\MetaApiException;
use App\Services\SendSlotAllocator;
use App\Services\StatsRecorder;
use Illuminate\Http\Client\ConnectionException;

trait HandlesMetaErrors
{
    /**
     * Returns normally when the job should stop (already failed/released); rethrows for transient errors.
     */
    protected function handleMeta(\Throwable $e, InstagramAccount $account, AutomationLog $log, string $bucket): void
    {
        if ($e instanceof ConnectionException) {
            throw $e;
        }

        if (! $e instanceof MetaApiException) {
            throw $e;
        }

        $stats = app(StatsRecorder::class);

        switch ($e->kind()) {
            case ApiErrorKind::RateLimit:
                app(SendSlotAllocator::class)->pushBack($bucket, (string) $account->ig_user_id, 900);
                $this->release(900 + random_int(1, 60));

                return;

            case ApiErrorKind::Token:
                $account->markNeedsReauth('Access token invalid or expired');
                $this->failLog($log, $e, $stats);
                $this->fail($e);

                return;

            case ApiErrorKind::Permission:
            case ApiErrorKind::Permanent:
                $this->failLog($log, $e, $stats);
                $this->fail($e);

                return;

            case ApiErrorKind::Transient:
                throw $e;
        }
    }

    private function failLog(AutomationLog $log, MetaApiException $e, StatsRecorder $stats): void
    {
        if ($log->quota_reserved) {
            $log->automation?->instagramAccount?->workspace?->releaseDm();
        }

        $log->update([
            'status' => LogStatus::Failed,
            'quota_reserved' => false,
            'error_code' => (string) ($e->metaCode ?? $e->httpStatus),
            'error_message' => mb_substr($e->getMessage(), 0, 500),
        ]);

        $stats->incr($log->automation_id, 'failures');
    }
}
