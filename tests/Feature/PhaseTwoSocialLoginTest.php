<?php

declare(strict_types=1);

use App\Integrations\Socialite\InstagramProvider;
use App\Models\PendingSocialSignup;
use App\Models\SocialAccount;
use App\Models\User;
use App\Services\SettingsService;
use App\Services\SocialAuthService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::findOrCreate('user', 'web');
    Role::findOrCreate('admin', 'web');
});

test('instagram socialite driver resolves to custom InstagramProvider', function () {
    $driver = Socialite::driver('instagram');

    expect($driver)->toBeInstanceOf(InstagramProvider::class);
});

test('case 1: existing linked social account logs in user directly', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $socialAccount = SocialAccount::query()->create([
        'user_id' => $user->id,
        'provider' => 'google',
        'provider_user_id' => 'google_sub_123456789',
        'provider_email' => $user->email,
        'access_token' => 'mock_access_token',
    ]);

    $socialiteUser = (new SocialiteUser)->map([
        'id' => 'google_sub_123456789',
        'email' => $user->email,
        'name' => $user->name,
    ]);
    $socialiteUser->token = 'updated_access_token';

    $service = app(SocialAuthService::class);
    $result = $service->handleCallback('google', $socialiteUser);

    expect($result['status'])->toBe('logged_in')
        ->and(Auth::id())->toBe($user->id)
        ->and($socialAccount->fresh()->access_token)->toBe('updated_access_token')
        ->and($socialAccount->fresh()->last_login_at)->not->toBeNull();
});

test('case 2: provider email matches existing verified user prevents silent account takeover', function () {
    $existingUser = User::factory()->create([
        'email' => 'creator@example.com',
        'email_verified_at' => now(),
    ]);

    $socialiteUser = (new SocialiteUser)->map([
        'id' => 'fb_user_999999',
        'email' => 'creator@example.com',
        'name' => 'Attacker or Alternate Account',
    ]);
    $socialiteUser->token = 'token_abc';

    $service = app(SocialAuthService::class);
    $result = $service->handleCallback('facebook', $socialiteUser);

    expect($result['status'])->toBe('email_conflict')
        ->and(Auth::check())->toBeFalse();
});

test('case 4: new user with verified provider creates user and workspace automatically', function () {
    $email = 'newcreator_'.uniqid().'@gmail.com';

    $socialiteUser = (new SocialiteUser)->map([
        'id' => 'google_user_unique_'.uniqid(),
        'email' => $email,
        'name' => 'Google Creator',
        'avatar' => 'https://lh3.googleusercontent.com/photo.jpg',
    ]);
    $socialiteUser->token = 'token_xyz';

    $service = app(SocialAuthService::class);
    $result = $service->handleCallback('google', $socialiteUser);

    expect($result['status'])->toBe('logged_in')
        ->and(Auth::check())->toBeTrue();

    $newUser = User::where('email', $email)->first();
    expect($newUser)->not->toBeNull()
        ->and($newUser->hasRole('user'))->toBeTrue()
        ->and($newUser->email_verified_at)->not->toBeNull()
        ->and($newUser->workspaces()->count())->toBe(1);

    expect(SocialAccount::where('user_id', $newUser->id)->where('provider', 'google')->exists())->toBeTrue();
});

test('case 5: provider without email creates pending social signup with 30 minute ttl', function () {
    $igUserId = 'ig_creator_'.uniqid();

    $socialiteUser = (new SocialiteUser)->map([
        'id' => $igUserId,
        'nickname' => 'coolcreator_ig',
        'name' => 'Cool Creator',
        'email' => null, // Instagram never returns email
        'avatar' => 'https://scontent.cdninstagram.com/avatar.jpg',
    ]);
    $socialiteUser->token = 'ig_long_lived_token_123';

    $service = app(SocialAuthService::class);
    $result = $service->handleCallback('instagram', $socialiteUser);

    expect($result['status'])->toBe('pending_email_required')
        ->and($result)->toHaveKey('token');

    $pending = PendingSocialSignup::where('token', $result['token'])->first();
    expect($pending)->not->toBeNull()
        ->and($pending->provider)->toBe('instagram')
        ->and($pending->provider_user_id)->toBe($igUserId)
        ->and($pending->expires_at->isFuture())->toBeTrue();
});

test('completing pending social signup creates user and workspace', function () {
    $pending = PendingSocialSignup::query()->create([
        'token' => 'test_signup_token_'.uniqid(),
        'provider' => 'instagram',
        'provider_user_id' => '178414009999',
        'provider_username' => 'photocreator',
        'provider_avatar' => 'https://instagram.com/pic.jpg',
        'provider_data' => [
            'name' => 'Photo Creator',
            'nickname' => 'photocreator',
            'token' => 'ig_token_abc',
            'expiresIn' => 5184000,
        ],
        'expires_at' => now()->addMinutes(30),
    ]);

    $service = app(SocialAuthService::class);
    $email = 'photocreator_'.uniqid().'@example.com';
    $user = $service->completePendingSignup($pending, $email, 'Photo Creator');

    expect($user)->not->toBeNull()
        ->and($user->email)->toBe($email)
        ->and($user->hasRole('user'))->toBeTrue()
        ->and($user->workspaces()->count())->toBe(1);

    expect(PendingSocialSignup::where('id', $pending->id)->exists())->toBeFalse();

    $social = SocialAccount::where('user_id', $user->id)->first();
    expect($social)->not->toBeNull()
        ->and($social->provider)->toBe('instagram')
        ->and($social->access_token)->toBe('ig_token_abc');
});

test('authenticated user can link additional social provider', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $socialiteUser = (new SocialiteUser)->map([
        'id' => 'fb_link_id_'.uniqid(),
        'email' => $user->email,
        'name' => $user->name,
    ]);
    $socialiteUser->token = 'linked_token';

    $service = app(SocialAuthService::class);
    $result = $service->handleCallback('facebook', $socialiteUser, $user);

    expect($result['status'])->toBe('account_linked')
        ->and($user->hasSocialAccount('facebook'))->toBeTrue();
});

test('unlinking blocks removing only sign in method when user has no password', function () {
    // User created via social auth without password
    $user = User::factory()->create(['password' => null]);
    $user->assignRole('user');

    SocialAccount::query()->create([
        'user_id' => $user->id,
        'provider' => 'google',
        'provider_user_id' => 'google_single_id',
        'access_token' => 'tok',
    ]);

    $service = app(SocialAuthService::class);

    expect(fn () => $service->unlink($user, 'google'))
        ->toThrow(RuntimeException::class, 'Cannot unlink your only sign-in method');
});

test('unlinking succeeds when user has a password set', function () {
    $user = User::factory()->create(['password' => Hash::make('password123')]);
    $user->assignRole('user');

    SocialAccount::query()->create([
        'user_id' => $user->id,
        'provider' => 'google',
        'provider_user_id' => 'google_del_id',
        'access_token' => 'tok',
    ]);

    $service = app(SocialAuthService::class);
    $service->unlink($user, 'google');

    expect($user->hasSocialAccount('google'))->toBeFalse();
});

test('disabled provider returns 404', function () {
    $settings = app(SettingsService::class);
    $settings->set('social_login_google_enabled', 'false');

    $response = $this->get(route('auth.social.redirect', 'google'));
    $response->assertNotFound();

    // Re-enable
    $settings->set('social_login_google_enabled', 'true');
});
