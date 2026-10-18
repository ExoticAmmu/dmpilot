<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $source
 * @property string $event_hash
 * @property string|null $entry_id
 * @property string|null $event_type
 * @property array<string, mixed> $payload
 * @property bool $signature_valid
 * @property string $status
 * @property int $attempts
 * @property string|null $error
 * @property Carbon|null $received_at
 * @property Carbon|null $processed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'source',
    'event_hash',
    'entry_id',
    'event_type',
    'payload',
    'signature_valid',
    'status',
    'attempts',
    'error',
    'received_at',
    'processed_at',
])]
class WebhookEvent extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'signature_valid' => 'boolean',
            'attempts' => 'integer',
            'received_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }
}
