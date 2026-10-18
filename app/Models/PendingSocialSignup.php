<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $token
 * @property string $provider
 * @property string $provider_user_id
 * @property string|null $provider_username
 * @property string|null $provider_avatar
 * @property array<string, mixed> $provider_data
 * @property string|null $email
 * @property string|null $verification_code
 * @property Carbon $expires_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'token',
    'provider',
    'provider_user_id',
    'provider_username',
    'provider_avatar',
    'provider_data',
    'email',
    'verification_code',
    'expires_at',
])]
class PendingSocialSignup extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'provider_data' => 'encrypted:array',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Check if this pending signup has expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }
}
