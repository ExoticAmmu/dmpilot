<?php

namespace App\Models;

use Database\Factories\AutomationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'instagram_account_id',
    'name',
    'trigger_type',
    'trigger_config',
    'flow_data',
    'status',
    'published_at',
    'total_triggered_count',
    'total_successful_sent_count',
])]
class Automation extends Model
{
    /** @use HasFactory<AutomationFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'trigger_config' => 'array',
            'flow_data' => 'array',
            'published_at' => 'datetime',
            'total_triggered_count' => 'integer',
            'total_successful_sent_count' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<InstagramAccount, $this>
     */
    public function instagramAccount(): BelongsTo
    {
        return $this->belongsTo(InstagramAccount::class);
    }

    /**
     * @return HasMany<TriggerLog, $this>
     */
    public function triggerLogs(): HasMany
    {
        return $this->hasMany(TriggerLog::class);
    }

    /**
     * Scope active automations for webhook matching.
     *
     * @param  Builder<$this>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('status', 'active');
    }
}
