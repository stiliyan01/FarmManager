<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Animal;
use App\Models\Farm;
use App\Models\User;

class AnimalPolicy
{
    public function view(User $user, Animal $animal): bool
    {
        return $user->can('view', $animal->farm);
    }

    public function create(User $user, Farm $farm): bool
    {
        return $user->role === Role::Owner && $farm->owner_id === $user->id;
    }

    public function update(User $user, Animal $animal): bool
    {
        return $user->role === Role::Owner && $animal->farm->owner_id === $user->id;
    }
}
