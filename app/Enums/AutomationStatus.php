<?php

declare(strict_types=1);

namespace App\Enums;

enum AutomationStatus: string
{
    case Active = 'active';
    case Paused = 'paused';
    case Draft = 'draft';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Paused => 'Paused',
            self::Draft => 'Draft',
        };
    }
}
