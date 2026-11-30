<?php

namespace App\Policies;

use App\Models\PlanRodaje;
use App\Models\User;

class PlanRodajePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user, PlanRodaje $planRodaje): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, PlanRodaje $planRodaje): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, PlanRodaje $planRodaje): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, PlanRodaje $planRodaje): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, PlanRodaje $planRodaje): bool
    {
        return $user->role === 'admin';
    }
}