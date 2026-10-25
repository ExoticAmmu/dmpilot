<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\InstagramAccount;
use App\Models\Workspace;
use App\Services\Instagram\InstagramGraphService;
use Illuminate\Support\Facades\Http;

class InstagramOnboardingService
{
    public function __construct(
        private InstagramGraphService $graph
    ) {}

    public function connect(Workspace $workspace, string $code): InstagramAccount
    {
        // 1. code -> short-lived token
        $shortResponse = Http::asForm()->post((string) config('instagram.oauth_token_url'), [
            'client_id' => config('instagram.app_id'),
            'client_secret' => config('instagram.app_secret'),
            'grant_type' => 'authorization_code',
            'redirect_uri' => config('instagram.redirect_uri'),
            'code' => $code,
        ])->throw()->json();

        $short = $shortResponse['data'][0] ?? $shortResponse;
        $shortToken = (string) ($short['access_token'] ?? '');

        // 2. short -> long-lived (60 days)
        $graphBase = rtrim((string) config('instagram.graph_base', 'https://graph.instagram.com'), '/');
        $long = Http::get("{$graphBase}/access_token", [
            'grant_type' => 'ig_exchange_token',
            'client_secret' => config('instagram.app_secret'),
            'access_token' => $shortToken,
        ])->throw()->json();

        $accessToken = (string) ($long['access_token'] ?? $shortToken);
        $expiresIn = (int) ($long['expires_in'] ?? 5184000); // 60 days default

        // 3. Profile
        $graphVersion = config('instagram.graph_version', 'v23.0');
        $me = Http::withToken($accessToken)
            ->get("{$graphBase}/{$graphVersion}/me", [
                'fields' => 'id,user_id,username,account_type,profile_picture_url',
            ])->throw()->json();

        $igUserId = (string) ($me['user_id'] ?? $me['id']);

        abort_if(
            $workspace->instagramAccounts()->count() >= $workspace->max_instagram_accounts
                && ! $workspace->instagramAccounts()->where('ig_user_id', $igUserId)->exists(),
            422,
            'Account limit reached for your plan.'
        );

        $account = InstagramAccount::updateOrCreate(
            ['ig_user_id' => $igUserId],
            [
                'workspace_id' => $workspace->id,
                'user_id' => $workspace->owner_id,
                'facebook_page_id' => (string) ($me['id'] ?? $igUserId),
                'instagram_business_id' => $igUserId,
                'name' => (string) ($me['username'] ?? 'Instagram Account'),
                'ig_scoped_id' => (string) $me['id'],
                'username' => (string) $me['username'],
                'account_type' => (string) ($me['account_type'] ?? 'BUSINESS'),
                'profile_picture_url' => $me['profile_picture_url'] ?? null,
                'access_token' => $accessToken,
                'token_expires_at' => now()->addSeconds($expiresIn),
                'token_refreshed_at' => now(),
                'scopes' => config('instagram.scopes'),
                'is_active' => true,
                'status' => 'connected',
                'needs_reauth' => false,
                'last_error' => null,
                'last_error_at' => null,
            ]
        );

        // 4. Webhook subscription per account
        try {
            $this->graph->subscribeWebhooks($account);
            $account->update([
                'is_webhook_subscribed' => true,
                'webhook_subscribed' => true,
            ]);
        } catch (\Throwable) {
            // Continue if subscription succeeds or fails
        }

        return $account;
    }
}
