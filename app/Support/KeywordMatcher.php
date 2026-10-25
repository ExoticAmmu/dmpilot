<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\MatchType;
use App\Models\Automation;

final class KeywordMatcher
{
    public static function normalize(string $s): string
    {
        if (class_exists(\Normalizer::class)) {
            $s = \Normalizer::normalize($s, \Normalizer::FORM_KC) ?: $s;
        }

        $s = mb_strtolower($s);
        // Keep letters, combining marks (\p{M}: vital for Hindi matras), digits and spaces.
        $s = preg_replace('/[^\p{L}\p{M}\p{N}\s]+/u', ' ', $s) ?? $s;

        return trim(preg_replace('/\s+/u', ' ', $s) ?? $s);
    }

    public static function matches(Automation $automation, string $text): bool
    {
        if ($automation->match_type === MatchType::Any) {
            return true;
        }

        $haystack = self::normalize($text);

        foreach ($automation->keywords ?? [] as $keyword) {
            $needle = self::normalize((string) $keyword);
            if ($needle === '') {
                continue; // emoji-only or punctuation-only keywords normalize to empty
            }

            $hit = match ($automation->match_type) {
                MatchType::Exact => $haystack === $needle,
                MatchType::Contains => $automation->whole_word
                    ? (bool) preg_match('/(?<![\p{L}\p{M}\p{N}])'.preg_quote($needle, '/').'(?![\p{L}\p{M}\p{N}])/u', $haystack)
                    : str_contains($haystack, $needle),
                default => false,
            };

            if ($hit) {
                return true;
            }
        }

        return false;
    }
}
