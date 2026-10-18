<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Database\Factories\InstagramAccountFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $workspace_id
 * @property string|null $facebook_user_id
 * @property string $facebook_page_id
 * @property string|null $ig_user_id
 * @property string $instagram_business_id
 * @property string $name
 * @property string $username
 * @property string $account_type
 * @property int|null $followers_count
 * @property text|null $profile_picture_url
 * @property string $access_token
 * @property Carbon|null $token_expires_at
 * @property Carbon|null $token_refreshed_at
 * @property array<string>|null $scopes
 * @property array<string>|null $subscribed_fields
 * @property bool $is_active
 * @property string $status
 * @property bool $webhook_subscribed
 * @property Carbon|null $last_webhook_at
 * @property string|null $last_error_code
 * @property string|null $last_error_message
 * @property int|null $connected_by_user_id
 * @property Carbon|null $connected_at
 * @property Carbon|null $disconnected_at
 * @property array<string, mixed>|null $metadata
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'user_id',
    'workspace_id',
    'facebook_user_id',
    'facebook_page_id',
    'ig_user_id',
    'instagram_business_id',
    'name',
    'username',
    'account_type',
    'followers_count',
    'profile_picture_url',
    'access_token',
    'token_expires_at',
    'token_refreshed_at',
    'scopes',
    'subscribed_fields',
    'is_active',
    'status',
    'webhook_subscribed',
    'last_webhook_at',
    'last_error_code',
    'last_error_message',
    'connected_by_user_id',
    'connected_at',
    'disconnected_at',
    'metadata',
])]
#[Hidden(['access_token'])]
class InstagramAccount extends Model
{
    /** @use HasFactory<InstagramAccountFactory> */
    use BelongsToWorkspace, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'access_token' => 'encrypted',
            'token_expires_at' => 'datetime',
            'token_refreshed_at' => 'datetime',
            'last_webhook_at' => 'datetime',
            'connected_at' => 'datetime',
            'disconnected_at' => 'datetime',
            'is_active' => 'boolean',
            'webhook_subscribed' => 'boolean',
            'scopes' => 'array',
            'subscribed_fields' => 'array',
            'metadata' => 'array',
            'followers_count' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Workspace, $this>
     */
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function connectedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'connected_by_user_id');
    }

    /**
     * @return HasMany<Automation, $this>
     */
    public function automations(): HasMany
    {
        return $this->hasMany(Automation::class);
    }

    /**
     * @return HasMany<InstagramContact, $this>
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(InstagramContact::class);
    }

    /**
     * @return HasMany<Conversation, $this>
     */
    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    /**
     * @return HasMany<Message, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * @return HasMany<TriggerLog, $this>
     */
    public function triggerLogs(): HasMany
    {
        return $this->hasMany(TriggerLog::class);
    }

    /**
     * Check if account is in connected state and active.
     */
    public function isConnected(): bool
    {
        return $this->is_active && $this->status === 'connected';
    }

    /**
     * Check if account requires user re-authorization.
     */
    public function needsReconnect(): bool
    {
        return $this->status === 'needs_reconnect' || ($this->token_expires_at && $this->token_expires_at->isPast());
    }
}
