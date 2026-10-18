<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\WorkspaceRole;
use App\Models\User;
use App\Models\Workspace;
use App\Models\WorkspaceMember;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWorkspace
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $workspaceId = session('current_workspace_id');
        $workspace = null;

        if ($workspaceId) {
            $workspace = $user->workspaces()->where('workspaces.id', $workspaceId)->first();
        }

        if (! $workspace) {
            $workspace = $user->workspaces()->first() ?? $user->ownedWorkspaces()->first();
        }

        if (! $workspace) {
            // Auto-provision a default personal workspace for the user
            $workspace = Workspace::query()->create([
                'name' => $user->name."'s Workspace",
                'owner_id' => $user->id,
                'timezone' => $user->timezone ?? 'UTC',
                'status' => 'active',
            ]);

            WorkspaceMember::query()->create([
                'workspace_id' => $workspace->id,
                'user_id' => $user->id,
                'role' => WorkspaceRole::Owner,
                'joined_at' => now(),
            ]);
        }

        session(['current_workspace_id' => $workspace->id]);
        app()->instance('current_workspace', $workspace);
        app()->instance('current_workspace_id', $workspace->id);

        return $next($request);
    }
}
