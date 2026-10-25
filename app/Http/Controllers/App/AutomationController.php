<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Enums\AutomationStatus;
use App\Enums\MediaScope;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAutomationRequest;
use App\Http\Requests\UpdateAutomationRequest;
use App\Models\Automation;
use App\Models\InstagramAccount;
use App\Models\Workspace;
use App\Services\Instagram\InstagramGraphService;
use App\Support\KeywordMatcher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AutomationController extends Controller
{
    public function index(Request $request): Response
    {
        /** @var Workspace $workspace */
        $workspace = $request->user()->currentWorkspace();

        $accounts = InstagramAccount::where('workspace_id', $workspace->id)
            ->where('is_active', true)
            ->get();

        $accountIds = $accounts->pluck('id');

        $query = Automation::with('instagramAccount')
            ->whereIn('instagram_account_id', $accountIds);

        if ($request->filled('account_id')) {
            $query->where('instagram_account_id', $request->query('account_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $automations = $query->latest()->paginate(15)->withQueryString();

        $totalTriggers = Automation::whereIn('instagram_account_id', $accountIds)->sum('triggers_count');
        $totalDms = Automation::whereIn('instagram_account_id', $accountIds)->sum('dms_sent_count');
        $totalClicks = Automation::whereIn('instagram_account_id', $accountIds)->sum('clicks_count');
        $totalLeads = Automation::whereIn('instagram_account_id', $accountIds)->sum('leads_count');

        return Inertia::render('App/Flows/Index', [
            'automations' => $automations,
            'accounts' => $accounts,
            'metrics' => [
                'triggers' => $totalTriggers,
                'dms_sent' => $totalDms,
                'clicks' => $totalClicks,
                'leads' => $totalLeads,
                'ctr' => $totalDms > 0 ? round(($totalClicks / $totalDms) * 100, 1) : 0,
            ],
            'filters' => $request->only(['account_id', 'status']),
        ]);
    }

    public function create(Request $request): Response
    {
        /** @var Workspace $workspace */
        $workspace = $request->user()->currentWorkspace();

        $accounts = InstagramAccount::where('workspace_id', $workspace->id)
            ->where('is_active', true)
            ->get();

        return Inertia::render('App/Flows/Builder', [
            'accounts' => $accounts,
            'automation' => null,
            'mode' => 'create',
        ]);
    }

    public function store(StoreAutomationRequest $request, InstagramGraphService $graph): RedirectResponse
    {
        $data = $request->validated();
        $account = InstagramAccount::findOrFail($data['instagram_account_id']);

        if ($data['media_scope'] === MediaScope::NextPost->value) {
            $data['armed_at'] = now();
            try {
                $media = $graph->listMedia($account, 1);
                $data['baseline_media_id'] = $media['data'][0]['id'] ?? null;
            } catch (\Throwable) {
                $data['baseline_media_id'] = null;
            }
        }

        $data['user_id'] = $request->user()->id;
        $data['status'] = AutomationStatus::Active->value;

        $automation = Automation::create($data);

        return redirect()->route('app.flows.index')->with('success', "Automation '{$automation->name}' created and activated!");
    }

    public function edit(Automation $automation, Request $request): Response
    {
        /** @var Workspace $workspace */
        $workspace = $request->user()->currentWorkspace();

        $accounts = InstagramAccount::where('workspace_id', $workspace->id)
            ->where('is_active', true)
            ->get();

        return Inertia::render('App/Flows/Builder', [
            'accounts' => $accounts,
            'automation' => $automation->load('instagramAccount'),
            'mode' => 'edit',
        ]);
    }

    public function update(UpdateAutomationRequest $request, Automation $automation, InstagramGraphService $graph): RedirectResponse
    {
        $data = $request->validated();

        if (isset($data['media_scope']) && $data['media_scope'] === MediaScope::NextPost->value && $automation->media_scope !== MediaScope::NextPost) {
            $data['armed_at'] = now();
            try {
                $media = $graph->listMedia($automation->instagramAccount, 1);
                $data['baseline_media_id'] = $media['data'][0]['id'] ?? null;
            } catch (\Throwable) {
                $data['baseline_media_id'] = null;
            }
        }

        $automation->update($data);

        return redirect()->route('app.flows.index')->with('success', "Automation '{$automation->name}' updated!");
    }

    public function destroy(Automation $automation): RedirectResponse
    {
        $automation->delete();

        return redirect()->route('app.flows.index')->with('success', 'Automation deleted.');
    }

    public function toggleStatus(Automation $automation): RedirectResponse
    {
        $newStatus = $automation->status === AutomationStatus::Active ? AutomationStatus::Paused : AutomationStatus::Active;
        $automation->update(['status' => $newStatus]);

        return back()->with('success', "Automation {$automation->name} is now {$newStatus->value}.");
    }

    public function testMatch(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'automation_id' => ['nullable', 'exists:automations,id'],
            'text' => ['required', 'string'],
            'match_type' => ['nullable', 'string'],
            'whole_word' => ['nullable', 'boolean'],
            'keywords' => ['nullable', 'array'],
        ]);

        if (! empty($validated['automation_id'])) {
            $automation = Automation::findOrFail($validated['automation_id']);
        } else {
            $automation = new Automation([
                'match_type' => $validated['match_type'] ?? 'contains',
                'whole_word' => (bool) ($validated['whole_word'] ?? true),
                'keywords' => $validated['keywords'] ?? [],
            ]);
        }

        $isMatch = KeywordMatcher::matches($automation, $validated['text']);
        $normalizedText = KeywordMatcher::normalize($validated['text']);

        return response()->json([
            'matches' => $isMatch,
            'normalized_text' => $normalizedText,
        ]);
    }
}
