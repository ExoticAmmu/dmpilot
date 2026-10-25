<?php

declare(strict_types=1);

use App\Enums\MatchType;
use App\Models\Automation;
use App\Support\KeywordMatcher;

test('normalizer normalizes case, accents, and ignores emojis and punctuation', function () {
    expect(KeywordMatcher::normalize('LINK!'))
        ->toBe('link')
        ->and(KeywordMatcher::normalize('Link 🔗 Please!!'))
        ->toBe('link please')
        ->and(KeywordMatcher::normalize('Café'))
        ->toBe('café');
});

test('keyword matcher matches whole word and avoids false positive substrings like unlink or blink', function () {
    $automation = new Automation([
        'match_type' => MatchType::Contains,
        'whole_word' => true,
        'keywords' => ['link'],
    ]);

    // Exact word & phrase matches
    expect(KeywordMatcher::matches($automation, 'link'))->toBeTrue()
        ->and(KeywordMatcher::matches($automation, 'LINK'))->toBeTrue()
        ->and(KeywordMatcher::matches($automation, 'Here is the link please!'))->toBeTrue()
        ->and(KeywordMatcher::matches($automation, 'Send LINK 🚀'))->toBeTrue();

    // Word boundary: must NOT match 'unlink' or 'blink'
    expect(KeywordMatcher::matches($automation, 'unlink'))->toBeFalse()
        ->and(KeywordMatcher::matches($automation, 'blink'))->toBeFalse()
        ->and(KeywordMatcher::matches($automation, 'hyperlink'))->toBeFalse();
});

test('keyword matcher matches without whole word when configured', function () {
    $automation = new Automation([
        'match_type' => MatchType::Contains,
        'whole_word' => false,
        'keywords' => ['link'],
    ]);

    expect(KeywordMatcher::matches($automation, 'unlink'))->toBeTrue()
        ->and(KeywordMatcher::matches($automation, 'hyperlink'))->toBeTrue();
});

test('keyword matcher works with unicode combining marks and hindi matras', function () {
    $automation = new Automation([
        'match_type' => MatchType::Contains,
        'whole_word' => true,
        'keywords' => ['किताब'],
    ]);

    expect(KeywordMatcher::matches($automation, 'यह एक अच्छी किताब है'))->toBeTrue()
        ->and(KeywordMatcher::matches($automation, 'किताब 📚'))->toBeTrue()
        ->and(KeywordMatcher::matches($automation, 'अलग शब्द'))->toBeFalse();
});

test('keyword matcher supports exact match type', function () {
    $automation = new Automation([
        'match_type' => MatchType::Exact,
        'keywords' => ['BUY NOW'],
    ]);

    expect(KeywordMatcher::matches($automation, 'BUY NOW'))->toBeTrue()
        ->and(KeywordMatcher::matches($automation, 'buy now!'))->toBeTrue()
        ->and(KeywordMatcher::matches($automation, 'buy now please'))->toBeFalse();
});

test('keyword matcher supports any match type', function () {
    $automation = new Automation([
        'match_type' => MatchType::Any,
    ]);

    expect(KeywordMatcher::matches($automation, 'anything at all'))->toBeTrue()
        ->and(KeywordMatcher::matches($automation, ''))->toBeTrue();
});
