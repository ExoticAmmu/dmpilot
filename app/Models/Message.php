<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $ulid
 * @property int $workspace_id
 * @property int $conversation_id
 * @property int $instagram_account_id
 * @property int $contact_id
 * @property string|null $meta_message_id
 * @property string $direction
 * @property string $sender_type
 * @property int|null $sender_user_id
 * @property string|null $text
 * @property string|null $media_type
 * @property string|null $media_url
 * @property string $status
 * @property string|null $error_code
 * @property string|null $error_message
 * @property string|null $reply_to_meta_id
 * @property Carbon|null $sent_at
 * @property Carbon|null $delivered_at
 * @property Carbon|null $read_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'ulid',
    'workspace_id',
    'conversation_id',
    'instagram_account_id',
    'contact_id',
    'meta_message_id',
    'direction',
    'sender_type',
    'sender_user_id',
    'text',
    'media_type',
    'media_url',
    'status',
    'error_code',
    'error_message',
    'reply_to_meta_id',
    'sent_at',
    'delivered_at',
    'read_at',
])]
class Message extends Model
{
    use BelongsToWorkspace, HasFactory;

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            if (empty($model->ulid)) {
                $model->ulid = (string) Str::ulid();
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'delivered_at' => 'datetime',
            'read_at' => 'datetime',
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
     * @return BelongsTo<Conversation, $this>
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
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
}
