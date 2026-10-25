<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Workspace;
use App\Services\InstagramOnboardingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InstagramOAuthController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        /** @var Workspace|null $workspace */
        $workspace = $request->user()?->currentWorkspace();

        if (! $workspace) {
            return redirect()->route('app.dashboard')->with('error', 'Please select a workspace first.');
        }

        $state = Str::random(40);
        $request->session()->put('ig_oauth_state', $state);
        $request->session()->put('ig_oauth_workspace', $workspace->id);

        $params = [
            'client_id' => config('instagram.app_id'),
            'redirect_uri' => config('instagram.redirect_uri'),
            'response_type' => 'code',
            'scope' => implode(',', config('instagram.scopes', [])),
            'state' => $state,
        ];

        return redirect()->away('https://www.instagram.com/oauth/authorize?'.http_build_query($params));
    }

    public function callback(Request $request, InstagramOnboardingService $onboarding): RedirectResponse
    {
        $sessionState = (string) $request->session()->pull('ig_oauth_state');
        $queryState = (string) $request->query('state');

        abort_unless(
            ! empty($sessionState) && hash_equals($sessionState, $queryState),
            403,
            'Invalid OAuth state'
        );

        if ($request->has('error')) {
            return redirect()->route('app.instagram.index')->with('error', 'Instagram connection was cancelled.');
        }

        $workspaceId = $request->session()->pull('ig_oauth_workspace');
        $workspace = Workspace::findOrFail($workspaceId);

        $code = (string) $request->query('code');

        try {
            $account = $onboarding->connect($workspace, $code);

            return redirect()->route('app.instagram.index')->with('success', "Instagram account @{$account->username} connected successfully!");
        } catch (\Throwable $e) {
            return redirect()->route('app.instagram.index')->with('error', 'Failed to connect Instagram account: '.$e->getMessage());
        }
    }
}
