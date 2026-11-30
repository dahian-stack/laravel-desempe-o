<?php

namespace App\Policies;

use App\Models\Produccion;
use App\Models\User;

class ProduccionPolicy
{
    /**
     * Determina si el usuario puede consultar el listado.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determina si puede consultar una producción.
     */
    public function view(User $user, Produccion $produccion): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determina si puede crear producciones.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determina si puede actualizar una producción.
     */
    public function update(User $user, Produccion $produccion): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determina si puede eliminar una producción.
     */
    public function delete(User $user, Produccion $produccion): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, Produccion $produccion): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, Produccion $produccion): bool
    {
        return $user->role === 'admin';
    }
}
