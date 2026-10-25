<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\InstagramAccount;
use App\Models\WebhookEvent;
use App\Services\Instagram\InstagramGraphService;
use App\Services\InstagramConnectionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InstagramAccountController extends Controller
{
    public function __construct(
        protected InstagramConnectionService $connectionService
    ) {}

    /**
     * Display connected Instagram accounts for the current workspace.
     */
    public function index(Request $request): Response
    {
        $workspace = $request->user()->currentWorkspace();

        $accounts = $workspace
            ? $workspace->instagramAccounts()
                ->select([
                    'id',
                    'workspace_id',
                    'ig_user_id',
                    'username',
                    'name',
                    'account_type',
                    'followers_count',
                    'profile_picture_url',
                    'status',
                    'is_active',
                    'webhook_subscribed',
                    'token_expires_at',
                    'last_webhook_at',
                    'created_at',
                ])
                ->latest()
                ->get()
                ->map(fn (InstagramAccount $acc): array => [
                    'id' => $acc->id,
                    'username' => $acc->username,
                    'name' => $acc->name,
                    'account_type' => $acc->account_type,
                    'followers_count' => $acc->followers_count,
                    'profile_picture_url' => $acc->profile_picture_url,
                    'status' => $acc->status,
                    'is_active' => $acc->is_active,
                    'webhook_subscribed' => $acc->webhook_subscribed,
                    'expires_in_days' => $acc->token_expires_at ? (int) max(0, now()->diffInDays($acc->token_expires_at, false)) : null,
                    'last_webhook_at' => $acc->last_webhook_at?->diffForHumans(),
                ])
            : [];

        return Inertia::render('App/Instagram/Index', [
            'accounts' => $accounts,
            'is_configured' => ! empty($this->connectionService->getClientId()),
            'client_id' => $this->connectionService->getClientId(),
        ]);
    }

    /**
     * Start the Instagram OAuth authorization flow.
     */
    public function connect(Request $request): RedirectResponse
    {
        $workspace = $request->user()->currentWorkspace();
        if (! $workspace) {
            return redirect()->route('app.dashboard')->withErrors([
                'workspace' => 'No active workspace found.',
            ]);
        }

        try {
            $authUrl = $this->connectionService->generateAuthorizeUrl($workspace, $request->user());

            return redirect()->away($authUrl);
        } catch (\RuntimeException $e) {
            return redirect()->route('app.instagram.index')->withErrors([
                'instagram' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Connect a demo Instagram account for local testing and verification.
     */
    public function connectDemo(Request $request): RedirectResponse
    {
        $workspace = $request->user()->currentWorkspace();
        if (! $workspace) {
            return redirect()->route('app.dashboard')->withErrors([
                'workspace' => 'No active workspace found.',
            ]);
        }

        $account = $this->connectionService->connectDemoAccount(
            $workspace,
            $request->user(),
            $request->input('username')
        );

        return redirect()->route('app.instagram.index')->with(
            'status',
            "Connected demo Instagram Professional account @{$account->username}! You can now build automations and test messages."
        );
    }

    /**
     * Handle the Instagram OAuth connection callback.
     */
    public function callback(Request $request): RedirectResponse
    {
        if ($request->has('error') || $request->has('error_reason')) {
            $desc = $request->get('error_description', 'Authorization was canceled.');

            return redirect()->route('app.instagram.index')->withErrors([
                'instagram' => "Meta authorization failed: {$desc}",
            ]);
        }

        $code = (string) $request->get('code');
        $state = (string) $request->get('state');

        try {
            $stateData = $this->connectionService->validateState($state);
            $account = $this->connectionService->handleCallback($code, $stateData);

            return redirect()->route('app.instagram.index')->with(
                'status',
                "Successfully connected Instagram Professional account @{$account->username}!"
            );
        } catch (\Throwable $e) {
            return redirect()->route('app.instagram.index')->withErrors([
                'instagram' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Disconnect an Instagram account.
     */
    public function disconnect(InstagramAccount $account, Request $request): RedirectResponse
    {
        $workspace = $request->user()->currentWorkspace();
        if ($account->workspace_id !== $workspace?->id) {
            abort(403);
        }

        $this->connectionService->disconnect($account, $request->user());

        return redirect()->route('app.instagram.index')->with(
            'status',
            "Disconnected @{$account->username} from your workspace."
        );
    }

    /**
     * View health diagnostics for a specific Instagram account (Section 6.3).
     */
    public function health(InstagramAccount $account, Request $request): Response
    {
        $workspace = $request->user()->currentWorkspace();
        if ($account->workspace_id !== $workspace?->id) {
            abort(403);
        }

        $recentWebhooks = WebhookEvent::query()
            ->where('entry_id', $account->ig_user_id ?: $account->instagram_business_id)
            ->latest()
            ->limit(10)
            ->get(['id', 'event_type', 'signature_valid', 'status', 'received_at']);

        return Inertia::render('App/Instagram/Health', [
            'account' => [
                'id' => $account->id,
                'name' => $account->name,
                'username' => $account->username,
                'account_type' => $account->account_type,
                'status' => $account->status,
                'webhook_subscribed' => $account->webhook_subscribed,
                'token_expires_at' => $account->token_expires_at?->toIso8601String(),
                'expires_in_days' => $account->token_expires_at ? (int) max(0, now()->diffInDays($account->token_expires_at, false)) : null,
                'last_webhook_at' => $account->last_webhook_at?->toIso8601String(),
                'total_contacts' => $account->contacts()->count(),
                'total_messages' => $account->messages()->count(),
                'total_conversations' => $account->conversations()->count(),
            ],
            'recent_webhooks' => $recentWebhooks,
        ]);
    }

    /**
     * Get media items for post/reel picker.
     */
    public function media(InstagramAccount $account, Request $request, InstagramGraphService $graph): JsonResponse
    {
        $workspace = $request->user()->currentWorkspace();
        if ($account->workspace_id !== $workspace?->id) {
            abort(403);
        }

        try {
            $limit = (int) $request->query('limit', 12);
            $after = $request->query('after') ? (string) $request->query('after') : null;
            $data = $graph->listMedia($account, $limit, $after);

            return response()->json($data);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage(), 'data' => []], 200);
        }
    }
}
