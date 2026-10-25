<?php

declare(strict_types=1);

namespace App\Services;

use App\Events\InstagramAccountConnected;
use App\Integrations\Instagram\Contracts\InstagramClientInterface;
use App\Models\InstagramAccount;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class InstagramConnectionService
{
    /**
     * Default required permissions for Instagram automation.
     */
    public const REQUIRED_SCOPES = [
        'instagram_business_basic',
        'instagram_business_manage_messages',
        'instagram_business_manage_comments',
    ];

    public function __construct(
        protected InstagramClientInterface $instagramClient,
        protected SettingsService $settings
    ) {}

    /**
     * Resolve the configured Meta/Instagram App ID / Client ID.
     */
    public function getClientId(): ?string
    {
        $clientId = $this->settings->get('instagram_client_id')
            ?: Config::get('services.instagram.client_id')
            ?: Config::get('instagram.app_id');

        return ! empty($clientId) ? (string) $clientId : null;
    }

    /**
     * Generate the OAuth authorization URL with signed state.
     */
    public function generateAuthorizeUrl(Workspace $workspace, User $user): string
    {
        $clientId = $this->getClientId();

        if (empty($clientId)) {
            throw new \RuntimeException('Instagram App ID is missing. Please set INSTAGRAM_APP_ID (or INSTAGRAM_CLIENT_ID) in your .env file or admin settings before connecting.');
        }

        $redirectUri = (string) Config::get('services.instagram.connect_redirect', route('app.instagram.callback'));

        $statePayload = Crypt::encryptString(json_encode([
            'workspace_id' => $workspace->id,
            'user_id' => $user->id,
            'nonce' => Str::random(16),
            'expires_at' => now()->addMinutes(10)->timestamp,
        ], JSON_THROW_ON_ERROR));

        $scope = implode(',', self::REQUIRED_SCOPES);

        return "https://www.instagram.com/oauth/authorize?enable_fb_login=0&force_authentication=1&client_id={$clientId}&redirect_uri=".urlencode($redirectUri).'&response_type=code&scope='.urlencode($scope).'&state='.urlencode($statePayload);
    }

    /**
     * Connect a demo / sandbox Instagram professional account for testing and development.
     */
    public function connectDemoAccount(Workspace $workspace, User $user, ?string $username = null): InstagramAccount
    {
        $handle = $username ? ltrim($username, '@') : 'dmpilot_creator_'.rand(10, 99);
        $igUserId = 'ig_demo_'.rand(100000000, 999999999);

        $account = InstagramAccount::query()->updateOrCreate(
            [
                'workspace_id' => $workspace->id,
                'username' => $handle,
            ],
            [
                'user_id' => $user->id,
                'facebook_page_id' => 'fb_demo_'.rand(100000000, 999999999),
                'instagram_business_id' => $igUserId,
                'ig_user_id' => $igUserId,
                'name' => ucwords(str_replace('_', ' ', $handle)),
                'account_type' => 'BUSINESS',
                'followers_count' => rand(1500, 48000),
                'profile_picture_url' => null,
                'access_token' => 'demo_access_token_'.Str::random(32),
                'token_expires_at' => now()->addDays(60),
                'token_refreshed_at' => now(),
                'scopes' => self::REQUIRED_SCOPES,
                'subscribed_fields' => ['messages', 'messaging_postbacks', 'messaging_seen', 'comments', 'mentions'],
                'status' => 'connected',
                'is_active' => true,
                'webhook_subscribed' => true,
                'connected_by_user_id' => $user->id,
                'connected_at' => now(),
                'disconnected_at' => null,
            ]
        );

        event(new InstagramAccountConnected($account));

        activity('instagram')
            ->performedOn($account)
            ->causedBy($user)
            ->log("Connected demo Instagram Professional account @{$account->username}");

        return $account;
    }

    /**
     * Validate the signed OAuth state parameter.
     *
     * @return array{workspace_id: int, user_id: int, nonce: string, expires_at: int}
     */
    public function validateState(string $state): array
    {
        try {
            $decrypted = Crypt::decryptString($state);
            $data = json_decode($decrypted, true, 512, JSON_THROW_ON_ERROR);

            if (empty($data['expires_at']) || now()->timestamp > (int) $data['expires_at']) {
                throw new \RuntimeException('Instagram connection request has expired. Please try connecting again.');
            }

            return $data;
        } catch (\Throwable $e) {
            throw new \RuntimeException('Invalid security state. Request may have been tampered with or expired.');
        }
    }

    /**
     * Complete the Instagram connection callback.
     */
    public function handleCallback(string $code, array $stateData): InstagramAccount
    {
        $workspace = Workspace::findOrFail($stateData['workspace_id']);
        $user = User::findOrFail($stateData['user_id']);
        $redirectUri = (string) Config::get('services.instagram.connect_redirect', route('app.instagram.callback'));

        // 1. Exchange code for short-lived token, then 60-day long-lived token
        $tokenExchange = $this->instagramClient->exchangeCodeForToken($code, $redirectUri);
        $shortLivedToken = $tokenExchange['access_token'];

        $longLivedData = $this->instagramClient->exchangeForLongLivedToken($shortLivedToken);
        $longLivedToken = $longLivedData['access_token'];
        $expiresIn = (int) ($longLivedData['expires_in'] ?? 5184000); // 60 days
        $tokenExpiresAt = now()->addSeconds($expiresIn);

        // 2. Fetch profile from Graph API
        $profile = $this->instagramClient->getUserProfile($longLivedToken);
        $igUserId = (string) $profile['id'];
        $accountType = strtoupper((string) ($profile['account_type'] ?? ''));

        // 3. Reject personal accounts per Section 6.2 rule 4
        if (! in_array($accountType, ['BUSINESS', 'MEDIA_CREATOR', 'CREATOR'], true)) {
            throw new \RuntimeException("Personal Instagram accounts cannot use automated messaging. Please switch @{$profile['username']} to an Instagram Professional (Business or Creator) account in your Instagram mobile app settings.");
        }

        // 4. Enforce plan limits (Section 6.2 rule 5)
        $activeCount = $workspace->instagramAccounts()->where('status', 'connected')->count();
        $plan = $workspace->owner->activeSubscription?->plan;
        $maxAccounts = (int) ($plan?->features['max_instagram_accounts'] ?? 1); // Free plan default: 1 account

        $existingInWorkspace = InstagramAccount::query()
            ->where('workspace_id', $workspace->id)
            ->where(function ($q) use ($igUserId) {
                $q->where('ig_user_id', $igUserId)
                    ->orWhere('instagram_business_id', $igUserId);
            })
            ->first();

        if (! $existingInWorkspace && $activeCount >= $maxAccounts) {
            throw new \RuntimeException("Workspace account limit reached ({$activeCount}/{$maxAccounts}). Please upgrade your DMPilot subscription to connect additional Instagram accounts.");
        }

        // 5. Prevent cross-workspace duplicate accounts (Section 6.2 rule 6)
        $conflictingAccount = InstagramAccount::query()
            ->where('workspace_id', '!=', $workspace->id)
            ->where('status', 'connected')
            ->where(function ($q) use ($igUserId) {
                $q->where('ig_user_id', $igUserId)
                    ->orWhere('instagram_business_id', $igUserId);
            })
            ->first();

        if ($conflictingAccount) {
            throw new \RuntimeException('This Instagram account is currently active in another workspace. Please disconnect it from that workspace before connecting it here.');
        }

        // 6. Subscribe to webhooks
        $subscribed = $this->instagramClient->subscribeWebhooks($igUserId, $longLivedToken, [
            'messages',
            'messaging_postbacks',
            'messaging_seen',
            'comments',
            'mentions',
        ]);

        // 7. Store / update account record
        $account = InstagramAccount::query()->updateOrCreate(
            [
                'workspace_id' => $workspace->id,
                'instagram_business_id' => $igUserId,
            ],
            [
                'user_id' => $user->id,
                'facebook_page_id' => (string) ($profile['facebook_page_id'] ?? $igUserId),
                'ig_user_id' => $igUserId,
                'name' => $profile['name'] ?? ($profile['username'] ?? 'Instagram Business'),
                'username' => (string) $profile['username'],
                'account_type' => $accountType,
                'followers_count' => (int) ($profile['followers_count'] ?? 0),
                'profile_picture_url' => $profile['profile_picture_url'] ?? null,
                'access_token' => $longLivedToken,
                'token_expires_at' => $tokenExpiresAt,
                'token_refreshed_at' => now(),
                'scopes' => self::REQUIRED_SCOPES,
                'subscribed_fields' => ['messages', 'messaging_postbacks', 'messaging_seen', 'comments', 'mentions'],
                'status' => 'connected',
                'is_active' => true,
                'webhook_subscribed' => $subscribed,
                'connected_by_user_id' => $user->id,
                'connected_at' => now(),
                'disconnected_at' => null,
            ]
        );

        event(new InstagramAccountConnected($account));

        activity('instagram')
            ->performedOn($account)
            ->causedBy($user)
            ->log("Connected Instagram Professional account @{$account->username}");

        return $account;
    }

    /**
     * Disconnect an Instagram account.
     */
    public function disconnect(InstagramAccount $account, User $user): void
    {
        $account->update([
            'status' => 'disconnected',
            'is_active' => false,
            'disconnected_at' => now(),
        ]);

        activity('instagram')
            ->performedOn($account)
            ->causedBy($user)
            ->log("Disconnected Instagram account @{$account->username}");
    }
}
