<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the workspace app dashboard.
     */
    public function __invoke(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();
        $workspace = $user->currentWorkspace();

        return Inertia::render('App/Dashboard/Index', [
            'workspace' => $workspace,
            'stats' => [
                'instagram_accounts_count' => $workspace?->instagramAccounts()->count() ?? 0,
                'active_automations_count' => $workspace?->automations()->where('automations.status', 'active')->count() ?? 0,
                'total_contacts_count' => $workspace?->contacts()->count() ?? 0,
                'total_messages_sent' => $workspace?->triggerLogs()->where('trigger_logs.status', 'completed')->count() ?? 0,
            ],
        ]);
    }
}
