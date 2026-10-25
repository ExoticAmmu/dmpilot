<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\WorkspaceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'ulid',
    'name',
    'owner_id',
    'timezone',
    'default_language',
    'branding',
    'settings',
    'status',
    'plan',
    'monthly_dm_limit',
    'dms_sent_this_month',
    'max_instagram_accounts',
    'billing_cycle_reset_at',
    'stripe_id',
    'pm_type',
    'pm_last_four',
    'trial_ends_at',
])]
class Workspace extends Model
{
    /** @use HasFactory<WorkspaceFactory> */
    use HasFactory, HasUlids, SoftDeletes;

    /**
     * Get the column name for the unique ULID.
     */
    public function uniqueIds(): array
    {
        return ['ulid'];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'branding' => 'array',
            'settings' => 'array',
            'billing_cycle_reset_at' => 'datetime',
            'trial_ends_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * @return HasMany<WorkspaceMember, $this>
     */
    public function members(): HasMany
    {
        return $this->hasMany(WorkspaceMember::class);
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'workspace_members')
            ->withPivot('role', 'joined_at')
            ->withTimestamps();
    }

    /**
     * @return HasMany<WorkspaceInvitation, $this>
     */
    public function invitations(): HasMany
    {
        return $this->hasMany(WorkspaceInvitation::class);
    }

    /**
     * @return HasMany<InstagramAccount, $this>
     */
    public function instagramAccounts(): HasMany
    {
        return $this->hasMany(InstagramAccount::class);
    }

    /**
     * @return HasManyThrough<Automation, InstagramAccount, $this>
     */
    public function automations(): HasManyThrough
    {
        return $this->hasManyThrough(Automation::class, InstagramAccount::class);
    }

    /**
     * @return HasMany<InstagramContact, $this>
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(InstagramContact::class);
    }

    /**
     * @return HasManyThrough<TriggerLog, InstagramAccount, $this>
     */
    public function triggerLogs(): HasManyThrough
    {
        return $this->hasManyThrough(TriggerLog::class, InstagramAccount::class);
    }

    /**
     * @return HasManyThrough<AutomationLog, InstagramAccount, $this>
     */
    public function automationLogs(): HasManyThrough
    {
        return $this->hasManyThrough(AutomationLog::class, InstagramAccount::class);
    }

    /**
     * @return HasMany<Subscription, $this>
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * @return HasOne<Subscription, $this>
     */
    public function activeSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class)->where('status', 'active')->latestOfMany();
    }

    /**
     * @return HasMany<Lead, $this>
     */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * Atomic reservation: increments only if under the monthly limit.
     */
    public function reserveDm(): bool
    {
        return static::whereKey($this->id)
            ->whereColumn('dms_sent_this_month', '<', 'monthly_dm_limit')
            ->increment('dms_sent_this_month') === 1;
    }

    /**
     * Release previously reserved DM quota upon permanent delivery failure.
     */
    public function releaseDm(): void
    {
        static::whereKey($this->id)->where('dms_sent_this_month', '>', 0)->decrement('dms_sent_this_month');
    }

    /**
     * Check if workspace has available DM capacity.
     */
    public function canSendDm(): bool
    {
        return $this->dms_sent_this_month < $this->monthly_dm_limit;
    }
}
