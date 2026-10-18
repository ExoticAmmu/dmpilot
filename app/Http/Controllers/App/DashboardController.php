<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Automation;
use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Models\TriggerLog;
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
                'instagram_accounts_count' => InstagramAccount::query()->count(),
                'active_automations_count' => Automation::query()->where('status', 'active')->count(),
                'total_contacts_count' => InstagramContact::query()->count(),
                'total_messages_sent' => TriggerLog::query()->where('status', 'completed')->count(),
            ],
        ]);
    }
}
