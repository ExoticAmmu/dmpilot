<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AutomationStatus;
use App\Enums\MatchType;
use App\Enums\MediaScope;
use App\Enums\TriggerType;
use Database\Factories\AutomationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

#[Fillable([
    'user_id',
    'instagram_account_id',
    'name',
    'status',
    'priority',
    'trigger_type',
    'media_scope',
    'target_media_id',
    'target_media_permalink',
    'armed_at',
    'baseline_media_id',
    'match_type',
    'whole_word',
    'keywords',
    'include_replies',
    'allow_repeat',
    'repeat_cooldown_hours',
    'reply_to_comment',
    'comment_reply_variations',
    'require_follow',
    'collect_email',
    'follow_gate_payload',
    'follow_retry_payload',
    'email_prompt_payload',
    'dm_payload',
    'triggers_count',
    'dms_sent_count',
    'clicks_count',
    'leads_count',
    'trigger_config',
    'flow_data',
    'published_at',
    'total_triggered_count',
    'total_successful_sent_count',
])]
class Automation extends Model
{
    /** @use HasFactory<AutomationFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'trigger_type' => TriggerType::class,
            'media_scope' => MediaScope::class,
            'match_type' => MatchType::class,
            'status' => AutomationStatus::class,
            'keywords' => 'array',
            'comment_reply_variations' => 'array',
            'dm_payload' => 'array',
            'follow_gate_payload' => 'array',
            'follow_retry_payload' => 'array',
            'email_prompt_payload' => 'array',
            'trigger_config' => 'array',
            'flow_data' => 'array',
            'whole_word' => 'boolean',
            'include_replies' => 'boolean',
            'allow_repeat' => 'boolean',
            'reply_to_comment' => 'boolean',
            'require_follow' => 'boolean',
            'collect_email' => 'boolean',
            'armed_at' => 'datetime',
            'published_at' => 'datetime',
            'triggers_count' => 'integer',
            'dms_sent_count' => 'integer',
            'clicks_count' => 'integer',
            'leads_count' => 'integer',
            'priority' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        $flush = fn (Automation $a) => Cache::forget("ig:automations:{$a->instagram_account_id}");
        static::saved($flush);
        static::deleted($flush);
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
     * @return HasMany<AutomationLog, $this>
     */
    public function logs(): HasMany
    {
        return $this->hasMany(AutomationLog::class);
    }

    /**
     * @return HasMany<ShortLink, $this>
     */
    public function shortLinks(): HasMany
    {
        return $this->hasMany(ShortLink::class);
    }

    /**
     * @return HasMany<Lead, $this>
     */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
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
        $query->where('status', AutomationStatus::Active->value);
    }
}
