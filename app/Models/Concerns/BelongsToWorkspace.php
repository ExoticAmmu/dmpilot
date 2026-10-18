<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Scopes\WorkspaceScope;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $workspace_id
 */
trait BelongsToWorkspace
{
    /**
     * Boot the trait and apply the global workspace scope.
     */
    public static function bootBelongsToWorkspace(): void
    {
        static::addGlobalScope(new WorkspaceScope);

        static::creating(function (Model $model): void {
            if (empty($model->workspace_id)) {
                $currentWorkspaceId = app()->bound('current_workspace_id')
                    ? app('current_workspace_id')
                    : session('current_workspace_id');

                if ($currentWorkspaceId !== null) {
                    $model->workspace_id = $currentWorkspaceId;
                }
            }
        });
    }

    /**
     * @return BelongsTo<Workspace, $this>
     */
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }
}
