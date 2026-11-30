<?php

namespace App\Policies;

use App\Models\Cliente;
use App\Models\User;

class ClientePolicy
{
    /**
     * Consultar el listado de clientes.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Consultar un cliente específico.
     */
    public function view(User $user, Cliente $cliente): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Crear clientes.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Actualizar clientes.
     */
    public function update(User $user, Cliente $cliente): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Eliminar clientes.
     */
    public function delete(User $user, Cliente $cliente): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, Cliente $cliente): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, Cliente $cliente): bool
    {
        return $user->role === 'admin';
    }
}