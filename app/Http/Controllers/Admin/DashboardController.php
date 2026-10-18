<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Automation;
use App\Models\InstagramAccount;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the admin platform dashboard.
     */
    public function __invoke(Request $request): Response
    {
        return Inertia::render('Admin/Dashboard/Index', [
            'metrics' => [
                'total_users' => User::query()->count(),
                'total_workspaces' => Workspace::query()->count(),
                'total_instagram_accounts' => InstagramAccount::query()->count(),
                'total_automations' => Automation::query()->count(),
            ],
            'system_health' => [
                'status' => 'operational',
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
            ],
        ]);
    }
}
