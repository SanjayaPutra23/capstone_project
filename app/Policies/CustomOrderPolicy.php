<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\CustomOrderStatus;
use App\Models\CustomOrder;
use App\Models\User;

class CustomOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isCustomer();
    }

    public function view(User $user, CustomOrder $customOrder): bool
    {
        return $user->isAdmin()
            || ($user->isCustomer() && $customOrder->user_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->isCustomer();
    }

    public function revise(User $user, CustomOrder $customOrder): bool
    {
        return $user->isCustomer()
            && $customOrder->user_id === $user->id
            && in_array($customOrder->status, [
                CustomOrderStatus::NEEDS_REVISION,
                CustomOrderStatus::QUOTED,
            ], true);
    }

    public function respondQuotation(User $user, CustomOrder $customOrder): bool
    {
        return $user->isCustomer()
            && $customOrder->user_id === $user->id
            && $customOrder->status === CustomOrderStatus::QUOTED;
    }

    public function viewFile(User $user, CustomOrder $customOrder): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isCustomer() && $customOrder->user_id === $user->id) {
            return true;
        }

        if (
            $user->isStaff()
            && in_array($customOrder->status, [
                CustomOrderStatus::IN_PRODUCTION,
                CustomOrderStatus::COMPLETED,
            ], true)
        ) {
            return true;
        }

        return false;
    }

    public function manage(User $user, ?CustomOrder $customOrder = null): bool
    {
        return $user->isAdmin();
    }
}
