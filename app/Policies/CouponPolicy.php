<?php

namespace App\Policies;

use App\Models\Coupon;
use App\Models\User;

class CouponPolicy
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
        return $user->isAdmin() || $user->isManager();
    }

    public function view(User $user, Coupon $coupon): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isManager()) {
            return $coupon->branch_id === $user->branch_id;
        }

        return false;
    }
}
