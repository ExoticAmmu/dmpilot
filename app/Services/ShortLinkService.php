<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Automation;
use App\Models\AutomationLog;
use App\Models\ShortLink;
use Illuminate\Support\Str;

class ShortLinkService
{
    /**
     * Generate tracked short URL for a destination link with tamper-proof log attribution.
     */
    public function urlFor(Automation $automation, string $url, string $label = '', ?AutomationLog $log = null): string
    {
        $url = trim($url);

        // Security: reject non-http(s) schemes or internal redirect loops
        if (! str_starts_with($url, 'https://') && ! str_starts_with($url, 'http://')) {
            return $url;
        }

        $appUrl = (string) config('app.url');
        if (str_starts_with($url, $appUrl.'/r/')) {
            return $url;
        }

        $link = ShortLink::firstOrCreate(
            [
                'automation_id' => $automation->id,
                'destination_url' => $url,
            ],
            [
                'code' => Str::lower(Str::random(8)),
                'label' => Str::limit($label ?: $url, 100),
            ]
        );

        $shortUrl = route('short.redirect', ['code' => $link->code]);

        if ($log) {
            $sig = substr(hash_hmac('sha256', (string) $log->id, (string) config('app.key')), 0, 8);
            $shortUrl .= "?l={$log->id}.{$sig}";
        }

        return $shortUrl;
    }

    /**
     * Verify attribution signature from URL and return valid AutomationLog ID.
     */
    public function verifyAttribution(?string $attribution): ?int
    {
        if (empty($attribution) || ! str_contains($attribution, '.')) {
            return null;
        }

        [$logIdStr, $sig] = explode('.', $attribution, 2);

        if (! ctype_digit($logIdStr)) {
            return null;
        }

        $logId = (int) $logIdStr;
        $expected = substr(hash_hmac('sha256', (string) $logId, (string) config('app.key')), 0, 8);

        if (hash_equals($expected, $sig)) {
            return $logId;
        }

        return null;
    }
}
