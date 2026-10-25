<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AutomationLog;
use App\Models\LinkClick;
use App\Models\ShortLink;
use App\Services\ShortLinkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ShortLinkRedirectController extends Controller
{
    public function __invoke(Request $request, string $code, ShortLinkService $shortLinkService): RedirectResponse
    {
        $link = ShortLink::where('code', $code)->firstOrFail();

        $ua = (string) $request->userAgent();
        // Link-preview crawlers (Instagram, Meta, WhatsApp) fetch URLs: do not count as human clicks
        $isBot = (bool) preg_match('/facebookexternalhit|facebot|Instagram.*bot|bot|crawler|spider|WhatsApp|Slackbot/i', $ua);

        $logId = $shortLinkService->verifyAttribution((string) $request->query('l'));

        $ip = (string) $request->ip();
        $appKey = (string) config('app.key');

        dispatch(function () use ($link, $logId, $isBot, $ip, $appKey, $ua) {
            LinkClick::create([
                'short_link_id' => $link->id,
                'automation_log_id' => $logId,
                'ip_hash' => hash('sha256', $ip.$appKey),
                'user_agent' => mb_substr($ua, 0, 255),
                'is_bot' => $isBot,
                'clicked_at' => now(),
            ]);

            if (! $isBot) {
                $link->increment('clicks_count');
                $link->automation()->increment('clicks_count');
                if ($logId) {
                    AutomationLog::whereKey($logId)->whereNull('clicked_at')->update(['clicked_at' => now()]);
                }
            }
        })->onQueue('default');

        return redirect()->away($link->destination_url, 302);
    }
}
