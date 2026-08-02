<?php

namespace App\Policies;

use App\Models\Branch;
use App\Models\User;

class BranchPolicy
{
    public function before(User $user, string $ability)
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Branch $branch): bool
    {
        // Admins can view all branches; managers should only view their own
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isManager()) {
            return $branch->id === $user->branch_id;
        }

        return false;
    }
}
