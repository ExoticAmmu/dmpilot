<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AutomationStatus;
use App\Models\Automation;
use App\Models\InstagramAccount;
use App\Support\KeywordMatcher;
use BackedEnum;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class AutomationMatcher
{
    /**
     * @return Collection<int, Automation>
     */
    public function activeFor(InstagramAccount $account): Collection
    {
        return Cache::remember("ig:automations:{$account->id}", 120, fn () => Automation::where('instagram_account_id', $account->id)
            ->whereIn('status', ['active', AutomationStatus::Active->value])
            ->get()
        );
    }

    public function firstMatch(
        Collection $automations,
        string $triggerType,
        ?string $mediaId,
        string $text,
        bool $isReply = false
    ): ?Automation {
        $getScope = fn (Automation $a): string => $a->media_scope instanceof BackedEnum
            ? (string) $a->media_scope->value
            : (string) ($a->media_scope ?? 'specific');

        $getType = fn (Automation $a): string => $a->trigger_type instanceof BackedEnum
            ? (string) $a->trigger_type->value
            : (string) ($a->trigger_type ?? 'comment');

        $specificity = fn (Automation $a): int => match ($getScope($a)) {
            'specific' => 0,
            'next_post' => 1,
            default => 2,
        };

        return $automations
            ->filter(fn (Automation $a) => $getType($a) === $triggerType || ($triggerType === 'comment' && in_array($getType($a), ['post_comment', 'reel_comment', 'comment'], true)))
            ->filter(fn (Automation $a) => ! $isReply || $a->include_replies)
            ->filter(fn (Automation $a) => match ($getScope($a)) {
                'all' => true,
                'specific' => $mediaId !== null && $a->target_media_id === $mediaId,
                'next_post' => false,
                default => false,
            })
            ->filter(fn (Automation $a) => KeywordMatcher::matches($a, $text))
            ->sort(fn (Automation $a, Automation $b) => [$b->priority, $specificity($a), $a->id] <=> [$a->priority, $specificity($b), $b->id])
            ->first();
    }
}
