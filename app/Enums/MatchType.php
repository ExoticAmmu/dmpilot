<?php

declare(strict_types=1);

namespace App\Enums;

enum MatchType: string
{
    case Exact = 'exact';
    case Contains = 'contains';
    case Any = 'any';

    public function label(): string
    {
        return match ($this) {
            self::Exact => 'Exact Match',
            self::Contains => 'Contains Keyword',
            self::Any => 'Any Comment / Message',
        };
    }
}
