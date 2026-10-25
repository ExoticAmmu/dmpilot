<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\InstagramAccount;
use App\Services\Instagram\InstagramGraphService;
use Illuminate\Console\Command;

class RefreshInstagramTokens extends Command
{
    protected $signature = 'instagram:refresh-tokens';

    protected $description = 'Refresh Instagram long-lived tokens nearing expiration';

    public function handle(InstagramGraphService $graph): int
    {
        $minAgeHours = (int) config('instagram.token.refresh_min_age_hours', 24);
        $withinDays = (int) config('instagram.token.refresh_within_days', 15);

        $accounts = InstagramAccount::query()
            ->where('is_active', true)
            ->where('needs_reauth', false)
            ->where(function ($q) use ($minAgeHours) {
                $q->whereNull('token_refreshed_at')
                    ->orWhere('token_refreshed_at', '<=', now()->subHours($minAgeHours));
            })
            ->where('token_expires_at', '<=', now()->addDays($withinDays))
            ->get();

        $this->info("Found {$accounts->count()} accounts eligible for token refresh.");

        foreach ($accounts as $account) {
            try {
                $r = $graph->refreshLongLivedToken($account->access_token);
                $account->update([
                    'access_token' => $r['access_token'],
                    'token_expires_at' => now()->addSeconds((int) ($r['expires_in'] ?? 5184000)),
                    'token_refreshed_at' => now(),
                    'last_error' => null,
                ]);

                $this->info("Refreshed token for @{$account->username}");
            } catch (\Throwable $e) {
                $this->error("Failed to refresh token for @{$account->username}: {$e->getMessage()}");
                $account->markNeedsReauth('Token refresh failed: '.$e->getMessage());
            }
        }

        // Accounts whose tokens already expired cannot be refreshed: mark for reauth
        $expiredAccounts = InstagramAccount::query()
            ->where('is_active', true)
            ->where('needs_reauth', false)
            ->where('token_expires_at', '<', now())
            ->get();

        foreach ($expiredAccounts as $account) {
            $account->markNeedsReauth('Token expired');
            $this->warn("Marked @{$account->username} as needs_reauth due to expired token.");
        }

        return self::SUCCESS;
    }
}
