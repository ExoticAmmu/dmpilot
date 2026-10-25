<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'automation_id',
    'date',
    'triggers',
    'dms_sent',
    'comment_replies',
    'clicks',
    'leads',
    'failures',
])]
class AutomationStatsDaily extends Model
{
    use HasFactory;

    protected $table = 'automation_stats_daily';

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'triggers' => 'integer',
            'dms_sent' => 'integer',
            'comment_replies' => 'integer',
            'clicks' => 'integer',
            'leads' => 'integer',
            'failures' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Automation, $this>
     */
    public function automation(): BelongsTo
    {
        return $this->belongsTo(Automation::class);
    }
}
