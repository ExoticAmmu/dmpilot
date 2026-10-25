<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Automation;
use App\Models\User;

class AutomationPolicy
{
    public function view(User $user, Automation $automation): bool
    {
        $workspace = $automation->instagramAccount?->workspace;
        if (! $workspace) {
            return $automation->user_id === $user->id;
        }

        return $workspace->owner_id === $user->id
            || $workspace->members()->where('user_id', $user->id)->exists();
    }

    public function update(User $user, Automation $automation): bool
    {
        $workspace = $automation->instagramAccount?->workspace;
        if (! $workspace) {
            return $automation->user_id === $user->id;
        }

        return $workspace->owner_id === $user->id
            || $workspace->members()->where('user_id', $user->id)->whereIn('role', ['admin', 'manager', 'editor', 'owner'])->exists();
    }

    public function delete(User $user, Automation $automation): bool
    {
        return $this->update($user, $automation);
    }
}
