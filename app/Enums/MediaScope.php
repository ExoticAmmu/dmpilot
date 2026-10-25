<?php

declare(strict_types=1);

namespace App\Enums;

enum MediaScope: string
{
    case Specific = 'specific';
    case All = 'all';
    case NextPost = 'next_post';

    public function label(): string
    {
        return match ($this) {
            self::Specific => 'Specific Post / Reel',
            self::All => 'All Posts & Reels',
            self::NextPost => 'Next Post (Auto-bind)',
        };
    }
}
