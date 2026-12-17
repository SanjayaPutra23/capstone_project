<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isCustomer();
    }

    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || ($user->isCustomer() && $order->user_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->isCustomer();
    }

    public function uploadPayment(User $user, Order $order): bool
    {
        return $user->isCustomer()
            && $order->user_id === $user->id
            && in_array($order->status, [
                OrderStatus::PENDING_PAYMENT,
                OrderStatus::WAITING_VERIFICATION,
                OrderStatus::REJECTED,
            ], true);
    }

    public function manage(User $user, ?Order $order = null): bool
    {
        return $user->isAdmin();
    }
}
