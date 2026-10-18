<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Http\Requests\App\SwitchWorkspaceRequest;
use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;

class WorkspaceController extends Controller
{
    /**
     * Switch current active workspace.
     */
    public function switch(SwitchWorkspaceRequest $request, Workspace $workspace): RedirectResponse
    {
        session(['current_workspace_id' => $workspace->id]);

        return back()->with('success', "Switched to workspace: {$workspace->name}");
    }
}
