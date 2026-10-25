<?php

declare(strict_types=1);

namespace App\Enums;

enum LogStatus: string
{
    case Queued = 'queued';
    case Scheduled = 'scheduled';
    case Sent = 'sent';
    case Failed = 'failed';
    case Skipped = 'skipped';

    public function label(): string
    {
        return match ($this) {
            self::Queued => 'Queued',
            self::Scheduled => 'Scheduled',
            self::Sent => 'Sent',
            self::Failed => 'Failed',
            self::Skipped => 'Skipped',
        };
    }
}
