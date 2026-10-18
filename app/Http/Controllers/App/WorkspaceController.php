<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WorkspaceController extends Controller
{
    /**
     * Switch current active workspace.
     */
    public function switch(Request $request, Workspace $workspace): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $isMember = $user->workspaces()->where('workspaces.id', $workspace->id)->exists()
            || $user->ownedWorkspaces()->where('id', $workspace->id)->exists();

        if (! $isMember) {
            abort(403, 'You do not have access to this workspace.');
        }

        session(['current_workspace_id' => $workspace->id]);

        return back()->with('success', "Switched to workspace: {$workspace->name}");
    }
}
