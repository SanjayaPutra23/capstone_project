<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Production;
use App\Models\User;

class ProductionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function view(User $user, Production $production): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function updateStage(User $user, Production $production): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function recordQc(User $user, Production $production): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function manageSchedule(User $user, ?Production $production = null): bool
    {
        return $user->isAdmin();
    }
}
