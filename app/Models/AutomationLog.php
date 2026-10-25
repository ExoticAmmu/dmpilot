<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\LogStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'automation_id',
    'instagram_account_id',
    'contact_id',
    'comment_id',
    'message_mid',
    'recipient_ig_id',
    'recipient_username',
    'trigger_text',
    'triggered_at',
    'status',
    'skip_reason',
    'scheduled_for',
    'quota_reserved',
    'comment_replied',
    'dm_sent',
    'meta_message_id',
    'error_code',
    'error_message',
    'dm_sent_at',
    'clicked_at',
])]
class AutomationLog extends Model
{
    use HasFactory, Prunable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => LogStatus::class,
            'triggered_at' => 'datetime',
            'scheduled_for' => 'datetime',
            'dm_sent_at' => 'datetime',
            'clicked_at' => 'datetime',
            'quota_reserved' => 'boolean',
            'comment_replied' => 'boolean',
            'dm_sent' => 'boolean',
        ];
    }

    /**
     * Prune logs older than 90 days.
     */
    public function prunable()
    {
        return static::where('created_at', '<=', now()->subDays(90));
    }

    /**
     * @return BelongsTo<Automation, $this>
     */
    public function automation(): BelongsTo
    {
        return $this->belongsTo(Automation::class);
    }

    /**
     * @return BelongsTo<InstagramAccount, $this>
     */
    public function instagramAccount(): BelongsTo
    {
        return $this->belongsTo(InstagramAccount::class);
    }

    /**
     * @return BelongsTo<InstagramContact, $this>
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(InstagramContact::class, 'contact_id');
    }

    /**
     * @return HasMany<LinkClick, $this>
     */
    public function linkClicks(): HasMany
    {
        return $this->hasMany(LinkClick::class);
    }
}
