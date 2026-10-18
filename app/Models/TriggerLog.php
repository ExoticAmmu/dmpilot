<?php

namespace App\Models;

use Database\Factories\TriggerLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'automation_id',
    'instagram_account_id',
    'event_id',
    'recipient_igsid',
    'recipient_username',
    'trigger_source',
    'input_text',
    'matched_keyword',
    'media_id',
    'status',
    'response_sent',
    'metadata',
    'error_message',
    'processed_at',
])]
class TriggerLog extends Model
{
    /** @use HasFactory<TriggerLogFactory> */
    use HasFactory;

    public const STATUS_RECEIVED = 'received';

    public const STATUS_QUEUED = 'queued';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_FAILED = 'failed';

    public const STATUS_SKIPPED_24H_WINDOW = 'skipped_24h_window';

    public const STATUS_SKIPPED_DUPLICATE = 'skipped_duplicate';

    public const STATUS_RATE_LIMITED = 'rate_limited';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'processed_at' => 'datetime',
        ];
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
}
