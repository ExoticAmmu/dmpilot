<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\DB;

class StatsRecorder
{
    private const COLUMNS = ['triggers', 'dms_sent', 'comment_replies', 'clicks', 'leads', 'failures'];

    public function incr(int $automationId, string $column, int $by = 1): void
    {
        if (! in_array($column, self::COLUMNS, true)) {
            return;
        }

        DB::table('automation_stats_daily')->upsert(
            [
                [
                    'automation_id' => $automationId,
                    'date' => today()->toDateString(),
                    $column => $by,
                ],
            ],
            ['automation_id', 'date'],
            [$column => DB::raw("{$column} + {$by}")]
        );
    }
}
