<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Automation;
use App\Models\AutomationLog;
use App\Models\AutomationStatsDaily;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AnalyticsController extends Controller
{
    public function index(Request $request): Response
    {
        /** @var Workspace $workspace */
        $workspace = $request->user()->currentWorkspace();

        $accountIds = $workspace->instagramAccounts()->pluck('id');
        $automationIds = Automation::whereIn('instagram_account_id', $accountIds)->pluck('id');

        $totalTriggers = (int) Automation::whereIn('id', $automationIds)->sum('triggers_count');
        $totalDms = (int) Automation::whereIn('id', $automationIds)->sum('dms_sent_count');
        $totalClicks = (int) Automation::whereIn('id', $automationIds)->sum('clicks_count');
        $totalLeads = (int) Automation::whereIn('id', $automationIds)->sum('leads_count');

        $ctr = $totalDms > 0 ? round(($totalClicks / $totalDms) * 100, 1) : 0;
        $conversionRate = $totalTriggers > 0 ? round(($totalLeads / $totalTriggers) * 100, 1) : 0;

        // Daily time-series for the last 14 days
        $startDate = now()->subDays(13)->toDateString();
        $dailyStats = AutomationStatsDaily::whereIn('automation_id', $automationIds)
            ->where('date', '>=', $startDate)
            ->orderBy('date')
            ->get()
            ->groupBy(fn ($item) => $item->date->toDateString())
            ->map(fn ($group) => [
                'triggers' => $group->sum('triggers'),
                'dms_sent' => $group->sum('dms_sent'),
                'clicks' => $group->sum('clicks'),
                'leads' => $group->sum('leads'),
            ]);

        // Recent logs
        $recentLogs = AutomationLog::with(['automation', 'contact'])
            ->whereIn('instagram_account_id', $accountIds)
            ->latest()
            ->limit(10)
            ->get();

        return Inertia::render('App/Analytics/Index', [
            'funnel' => [
                'triggers' => $totalTriggers,
                'dms_sent' => $totalDms,
                'clicks' => $totalClicks,
                'leads' => $totalLeads,
                'ctr' => $ctr,
                'conversion_rate' => $conversionRate,
            ],
            'daily_stats' => $dailyStats,
            'recent_logs' => $recentLogs,
        ]);
    }
}
