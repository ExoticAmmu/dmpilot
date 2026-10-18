<?php

declare(strict_types=1);

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class WorkspaceScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $currentWorkspaceId = app()->bound('current_workspace_id')
            ? app('current_workspace_id')
            : session('current_workspace_id');

        if ($currentWorkspaceId !== null) {
            $builder->where($model->qualifyColumn('workspace_id'), $currentWorkspaceId);
        }
    }
}
