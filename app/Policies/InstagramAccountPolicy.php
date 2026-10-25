<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\InstagramAccount;
use App\Models\User;

class InstagramAccountPolicy
{
    public function view(User $user, InstagramAccount $account): bool
    {
        $workspace = $account->workspace;
        if (! $workspace) {
            return $account->user_id === $user->id;
        }

        return $workspace->owner_id === $user->id
            || $workspace->members()->where('user_id', $user->id)->exists();
    }

    public function delete(User $user, InstagramAccount $account): bool
    {
        $workspace = $account->workspace;
        if (! $workspace) {
            return $account->user_id === $user->id;
        }

        return $workspace->owner_id === $user->id
            || $workspace->members()->where('user_id', $user->id)->whereIn('role', ['admin', 'manager', 'owner'])->exists();
    }
}
