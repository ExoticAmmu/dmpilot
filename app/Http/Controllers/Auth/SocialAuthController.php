<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PendingSocialSignup;
use App\Services\SocialAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class SocialAuthController extends Controller
{
    public function __construct(
        protected SocialAuthService $socialAuthService
    ) {}

    /**
     * Redirect the user to the provider's authentication page.
     */
    public function redirect(string $provider): SymfonyResponse
    {
        if (! $this->socialAuthService->isProviderEnabled($provider)) {
            abort(404, "Social login provider [{$provider}] is not available.");
        }

        $this->socialAuthService->configureProvider($provider);

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Handle the provider's OAuth callback.
     */
    public function callback(string $provider, Request $request): RedirectResponse
    {
        if (! $this->socialAuthService->isProviderEnabled($provider)) {
            abort(404, "Social login provider [{$provider}] is not available.");
        }

        // Handle error responses from provider (e.g. user canceled or denied permission)
        if ($request->has('error') || $request->has('error_code')) {
            $errorDesc = $request->get('error_description', 'Sign-in request was canceled or denied.');

            return redirect()->route('login')->withErrors([
                'social' => "Unable to authenticate with {$provider}: {$errorDesc}",
            ]);
        }

        $this->socialAuthService->configureProvider($provider);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors([
                'social' => "Authentication with {$provider} failed: ".$e->getMessage(),
            ]);
        }

        $result = $this->socialAuthService->handleCallback($provider, $socialUser, $request->user());

        return match ($result['status']) {
            'logged_in' => redirect()->intended(route('app.dashboard')),
            'account_linked' => redirect()->back()->with('status', ucfirst($provider).' account linked successfully!'),
            'email_conflict' => redirect()->route('login')->withErrors([
                'email' => $result['message'],
            ]),
            'unverified_conflict' => redirect()->route('login')->withErrors([
                'email' => $result['message'],
            ]),
            'pending_email_required' => redirect()->route('auth.social.complete-email', ['token' => $result['token']]),
            default => redirect()->route('login')->withErrors([
                'social' => $result['message'] ?? 'An error occurred during social login.',
            ]),
        };
    }

    /**
     * Display the email completion form for providers that do not return email (e.g. Instagram).
     */
    public function showCompleteEmail(Request $request): Response|RedirectResponse
    {
        $token = (string) $request->query('token');
        $pending = PendingSocialSignup::query()->where('token', $token)->first();

        if (! $pending || $pending->isExpired()) {
            return redirect()->route('login')->withErrors([
                'social' => 'Your social registration session has expired. Please try signing in again.',
            ]);
        }

        return Inertia::render('auth/CompleteSocialEmail', [
            'token' => $pending->token,
            'provider' => $pending->provider,
            'provider_username' => $pending->provider_username,
            'provider_avatar' => $pending->provider_avatar,
        ]);
    }

    /**
     * Store the user's completed email and finalize registration.
     */
    public function storeCompleteEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        ]);

        $pending = PendingSocialSignup::query()->where('token', $request->token)->first();

        if (! $pending || $pending->isExpired()) {
            return redirect()->route('login')->withErrors([
                'social' => 'Your social registration session has expired. Please try signing in again.',
            ]);
        }

        $user = $this->socialAuthService->completePendingSignup(
            $pending,
            (string) $request->email,
            (string) $request->name
        );

        Auth::login($user, remember: true);

        return redirect()->intended(route('app.dashboard'));
    }

    /**
     * Unlink a connected social provider from the authenticated user.
     */
    public function unlink(string $provider, Request $request): RedirectResponse
    {
        try {
            $this->socialAuthService->unlink($request->user(), $provider);

            return redirect()->back()->with('status', ucfirst($provider).' account unlinked successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->withErrors([
                'social' => $e->getMessage(),
            ]);
        }
    }
}
