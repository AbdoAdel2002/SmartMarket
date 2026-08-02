<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function before(User $user, string $ability): ?bool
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

    public function view(User $user, Order $order): bool
    {
        if ($user->isManager()) {
            return $order->branch_id === $user->branch_id;
        }

        return $order->user_id === $user->id;
    }

    public function update(User $user, Order $order): bool
    {
        if ($user->isManager()) {
            return $order->branch_id === $user->branch_id;
        }

        return false;
    }
}
