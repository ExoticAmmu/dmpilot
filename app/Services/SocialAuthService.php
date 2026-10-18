<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\WorkspaceRole;
use App\Models\PendingSocialSignup;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use App\Models\WorkspaceMember;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Spatie\Permission\Models\Role;

class SocialAuthService
{
    /**
     * Supported social identity providers.
     *
     * @var array<string, string>
     */
    public const SUPPORTED_PROVIDERS = [
        'google' => 'Google',
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
    ];

    public function __construct(
        protected SettingsService $settings
    ) {}

    /**
     * Check if a specific provider is enabled by admin configuration.
     */
    public function isProviderEnabled(string $provider): bool
    {
        if (! array_key_exists($provider, self::SUPPORTED_PROVIDERS)) {
            return false;
        }

        $enabledInSettings = $this->settings->get("social_login_{$provider}_enabled");
        if ($enabledInSettings !== null) {
            return filter_var($enabledInSettings, FILTER_VALIDATE_BOOLEAN);
        }

        return (bool) Config::get("services.{$provider}.enabled", false);
    }

    /**
     * Configure runtime client credentials for Socialite from the encrypted settings table.
     */
    public function configureProvider(string $provider): void
    {
        $clientId = $this->settings->get("social_login_{$provider}_client_id")
            ?: Config::get("services.{$provider}.client_id");

        $clientSecret = $this->settings->get("social_login_{$provider}_client_secret")
            ?: Config::get("services.{$provider}.client_secret");

        if ($clientId) {
            Config::set("services.{$provider}.client_id", $clientId);
        }

        if ($clientSecret) {
            Config::set("services.{$provider}.client_secret", $clientSecret);
        }
    }

    /**
     * Get array of all currently enabled providers for the UI.
     *
     * @return array<int, array{provider: string, name: string}>
     */
    public function getEnabledProviders(): array
    {
        $providers = [];

        foreach (self::SUPPORTED_PROVIDERS as $key => $name) {
            if ($this->isProviderEnabled($key)) {
                $providers[] = [
                    'provider' => $key,
                    'name' => $name,
                ];
            }
        }

        return $providers;
    }

    /**
     * Handle the OAuth callback adhering strictly to Section 5.3 Behavior Matrix.
     *
     * @return array{status: string, user?: User, email?: string, token?: string, message?: string}
     */
    public function handleCallback(string $provider, SocialiteUser $socialUser, ?User $currentUser = null): array
    {
        $providerUserId = (string) $socialUser->getId();
        $providerEmail = $socialUser->getEmail();

        // SCENARIO A: Currently authenticated user linking a provider from Profile Settings (Section 5.5)
        if ($currentUser !== null) {
            $existing = SocialAccount::query()
                ->where('provider', $provider)
                ->where('provider_user_id', $providerUserId)
                ->first();

            if ($existing && $existing->user_id !== $currentUser->id) {
                return [
                    'status' => 'error',
                    'message' => 'This '.ucfirst($provider).' account is already linked to another user account.',
                ];
            }

            $this->storeOrUpdateSocialAccount($currentUser, $provider, $socialUser);

            activity('auth')
                ->performedOn($currentUser)
                ->withProperties(['provider' => $provider])
                ->log('Linked social account: '.ucfirst($provider));

            return [
                'status' => 'account_linked',
                'user' => $currentUser,
            ];
        }

        // SCENARIO B: Guest Visitor signing in or signing up
        // Case 1: Provider ID already linked to a user -> Log in that user
        $socialAccount = SocialAccount::query()
            ->where('provider', $provider)
            ->where('provider_user_id', $providerUserId)
            ->first();

        if ($socialAccount) {
            $this->updateSocialAccountTokens($socialAccount, $socialUser);
            Auth::login($socialAccount->user, remember: true);

            activity('auth')
                ->performedOn($socialAccount->user)
                ->withProperties(['provider' => $provider])
                ->log('Logged in via '.ucfirst($provider));

            return [
                'status' => 'logged_in',
                'user' => $socialAccount->user,
            ];
        }

        // Case 2 & 3: No direct provider link, but an email is returned from the provider
        if (! empty($providerEmail)) {
            $existingUser = User::query()->where('email', $providerEmail)->first();

            if ($existingUser) {
                // Case 2: Provider email matches an existing verified user email -> DO NOT silently link!
                if ($existingUser->hasVerifiedEmail()) {
                    return [
                        'status' => 'email_conflict',
                        'email' => $providerEmail,
                        'message' => "An account with {$providerEmail} already exists. Please log in with your password to link your ".ucfirst($provider).' account.',
                    ];
                }

                // Case 3: Provider email matches existing unverified user
                return [
                    'status' => 'unverified_conflict',
                    'email' => $providerEmail,
                    'message' => 'An unverified account with this email exists. Please verify your email first before logging in.',
                ];
            }

            // Case 4: No match, email present -> Create user, workspace, and link social account
            $newUser = DB::transaction(function () use ($socialUser, $provider, $providerEmail) {
                Role::findOrCreate('user', 'web');

                // Google verifies user emails by contract
                $emailVerifiedAt = $provider === 'google' ? now() : null;

                $user = User::query()->create([
                    'name' => $socialUser->getName() ?: ($socialUser->getNickname() ?: 'User'),
                    'email' => $providerEmail,
                    'avatar_url' => $socialUser->getAvatar(),
                    'email_verified_at' => $emailVerifiedAt,
                    'is_active' => true,
                ]);

                $user->assignRole('user');

                $workspace = Workspace::query()->create([
                    'name' => $user->name."'s Workspace",
                    'owner_id' => $user->id,
                    'timezone' => 'UTC',
                    'status' => 'active',
                ]);

                WorkspaceMember::query()->create([
                    'workspace_id' => $workspace->id,
                    'user_id' => $user->id,
                    'role' => WorkspaceRole::Owner,
                    'joined_at' => now(),
                ]);

                $this->storeOrUpdateSocialAccount($user, $provider, $socialUser);

                return $user;
            });

            Auth::login($newUser, remember: true);

            activity('auth')
                ->performedOn($newUser)
                ->withProperties(['provider' => $provider])
                ->log('Registered and logged in via '.ucfirst($provider));

            return [
                'status' => 'logged_in',
                'user' => $newUser,
            ];
        }

        // Case 5: No match, NO email present (Instagram, or Facebook when email is private)
        // Store in pending_social_signups with 30-minute TTL and redirect to complete email flow
        $pending = PendingSocialSignup::query()->create([
            'token' => Str::random(40),
            'provider' => $provider,
            'provider_user_id' => $providerUserId,
            'provider_username' => $socialUser->getNickname(),
            'provider_avatar' => $socialUser->getAvatar(),
            'provider_data' => [
                'name' => $socialUser->getName(),
                'nickname' => $socialUser->getNickname(),
                'avatar' => $socialUser->getAvatar(),
                'token' => $socialUser->token,
                'refreshToken' => $socialUser->refreshToken,
                'expiresIn' => $socialUser->expiresIn,
                'raw' => $socialUser->getRaw(),
            ],
            'expires_at' => now()->addMinutes(30),
        ]);

        return [
            'status' => 'pending_email_required',
            'token' => $pending->token,
            'message' => 'Please provide your email address to complete your registration.',
        ];
    }

    /**
     * Complete the pending social signup once the user submits and verifies their email.
     */
    public function completePendingSignup(PendingSocialSignup $pending, string $email, ?string $name = null): User
    {
        return DB::transaction(function () use ($pending, $email, $name) {
            Role::findOrCreate('user', 'web');

            $data = $pending->provider_data;
            $displayName = $name ?: ($data['name'] ?? ($data['nickname'] ?? 'User'));

            $user = User::query()->create([
                'name' => $displayName,
                'email' => $email,
                'avatar_url' => $pending->provider_avatar,
                'email_verified_at' => now(),
                'is_active' => true,
            ]);

            $user->assignRole('user');

            $workspace = Workspace::query()->create([
                'name' => $user->name."'s Workspace",
                'owner_id' => $user->id,
                'timezone' => 'UTC',
                'status' => 'active',
            ]);

            WorkspaceMember::query()->create([
                'workspace_id' => $workspace->id,
                'user_id' => $user->id,
                'role' => WorkspaceRole::Owner,
                'joined_at' => now(),
            ]);

            $expiresAt = ! empty($data['expiresIn'])
                ? now()->addSeconds((int) $data['expiresIn'])
                : null;

            SocialAccount::query()->create([
                'user_id' => $user->id,
                'provider' => $pending->provider,
                'provider_user_id' => $pending->provider_user_id,
                'provider_username' => $pending->provider_username,
                'provider_email' => $email,
                'avatar_url' => $pending->provider_avatar,
                'access_token' => $data['token'] ?? '',
                'refresh_token' => $data['refreshToken'] ?? null,
                'token_expires_at' => $expiresAt,
                'last_login_at' => now(),
            ]);

            $pending->delete();

            return $user;
        });
    }

    /**
     * Unlink a social provider from an authenticated user.
     */
    public function unlink(User $user, string $provider): void
    {
        if (! $user->canUnlinkSocialAccount()) {
            throw new \RuntimeException('Cannot unlink your only sign-in method. Please set a password or link another account first.');
        }

        $socialAccount = $user->socialAccounts()->where('provider', $provider)->first();

        if ($socialAccount) {
            $socialAccount->delete();

            activity('auth')
                ->performedOn($user)
                ->withProperties(['provider' => $provider])
                ->log('Unlinked social account: '.ucfirst($provider));
        }
    }

    /**
     * Store or update a SocialAccount model.
     */
    protected function storeOrUpdateSocialAccount(User $user, string $provider, SocialiteUser $socialUser): SocialAccount
    {
        $expiresAt = $socialUser->expiresIn ? now()->addSeconds((int) $socialUser->expiresIn) : null;

        return SocialAccount::query()->updateOrCreate(
            [
                'provider' => $provider,
                'provider_user_id' => (string) $socialUser->getId(),
            ],
            [
                'user_id' => $user->id,
                'provider_username' => $socialUser->getNickname(),
                'provider_email' => $socialUser->getEmail(),
                'avatar_url' => $socialUser->getAvatar(),
                'access_token' => $socialUser->token,
                'refresh_token' => $socialUser->refreshToken,
                'token_expires_at' => $expiresAt,
                'last_login_at' => now(),
            ]
        );
    }

    /**
     * Update access tokens upon login.
     */
    protected function updateSocialAccountTokens(SocialAccount $socialAccount, SocialiteUser $socialUser): void
    {
        $expiresAt = $socialUser->expiresIn ? now()->addSeconds((int) $socialUser->expiresIn) : null;

        $socialAccount->access_token = $socialUser->token;
        if ($socialUser->refreshToken) {
            $socialAccount->refresh_token = $socialUser->refreshToken;
        }
        if ($expiresAt) {
            $socialAccount->token_expires_at = $expiresAt;
        }
        $socialAccount->last_login_at = now();
        $socialAccount->save();
    }
}
