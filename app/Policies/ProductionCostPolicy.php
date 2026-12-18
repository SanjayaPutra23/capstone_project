<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ProductionCost;
use App\Models\User;

class ProductionCostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function manage(User $user, ?ProductionCost $productionCost = null): bool
    {
        return $user->isAdmin();
    }
}
