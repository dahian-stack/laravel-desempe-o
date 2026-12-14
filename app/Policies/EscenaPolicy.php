<?php

namespace App\Policies;

use App\Models\Escena;
use App\Models\User;

class EscenaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user, Escena $escena): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Escena $escena): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Escena $escena): bool
    {
        return $user->role === 'admin';
    }
}
