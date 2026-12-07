<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, User $employee): bool
    {
        if (! $user->is_active) {
            return false;
        }

        return $user->isAdministrator() || $employee->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active && $user->isAdministrator();
    }

    public function update(User $user, User $employee): bool
    {
        return $user->is_active && $user->isAdministrator();
    }

    public function toggleActive(User $user, User $employee): bool
    {
        return $user->is_active && $user->isAdministrator() && $user->id !== $employee->id;
    }
}
