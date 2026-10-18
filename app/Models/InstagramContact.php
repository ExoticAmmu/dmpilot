<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Database\Factories\InstagramContactFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $workspace_id
 * @property int $instagram_account_id
 * @property string $igsid
 * @property string|null $username
 * @property string|null $name
 * @property string|null $first_name
 * @property string|null $last_name
 * @property text|null $profile_pic_url
 * @property Carbon|null $last_interaction_at
 * @property Carbon|null $last_user_message_at
 * @property string|null $last_interaction_type
 * @property string $subscription_status
 * @property string $opt_in_source
 * @property int|null $assigned_user_id
 * @property string|null $notes
 * @property array<string>|null $tags
 * @property array<string, mixed>|null $custom_fields
 * @property bool $is_blocked
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'workspace_id',
    'instagram_account_id',
    'igsid',
    'username',
    'name',
    'first_name',
    'last_name',
    'profile_pic_url',
    'last_interaction_at',
    'last_user_message_at',
    'last_interaction_type',
    'subscription_status',
    'opt_in_source',
    'assigned_user_id',
    'notes',
    'tags',
    'custom_fields',
    'is_blocked',
])]
class InstagramContact extends Model
{
    /** @use HasFactory<InstagramContactFactory> */
    use BelongsToWorkspace, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_interaction_at' => 'datetime',
            'last_user_message_at' => 'datetime',
            'tags' => 'array',
            'custom_fields' => 'array',
            'is_blocked' => 'boolean',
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
     * @return BelongsTo<InstagramAccount, $this>
     */
    public function instagramAccount(): BelongsTo
    {
        return $this->belongsTo(InstagramAccount::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    /**
     * @return HasMany<Conversation, $this>
     */
    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'contact_id');
    }

    /**
     * @return HasMany<Message, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'contact_id');
    }

    /**
     * Check if the contact has interacted within the Meta 24-hour messaging window.
     */
    public function isWithin24HourWindow(): bool
    {
        $timestamp = $this->last_user_message_at ?? $this->last_interaction_at;

        if ($timestamp === null) {
            return false;
        }

        return $timestamp->isAfter(now()->subHours(24));
    }
}
