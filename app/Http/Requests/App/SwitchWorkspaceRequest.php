<?php

declare(strict_types=1);

namespace App\Http\Requests\App;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Foundation\Http\FormRequest;

class SwitchWorkspaceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to switch to the target workspace.
     */
    public function authorize(): bool
    {
        /** @var User|null $user */
        $user = $this->user();
        /** @var Workspace|null $workspace */
        $workspace = $this->route('workspace');

        if (! $user || ! $workspace) {
            return false;
        }

        return $user->workspaces()->where('workspaces.id', $workspace->id)->exists()
            || $user->ownedWorkspaces()->where('id', $workspace->id)->exists();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [];
    }
}
