<?php

namespace App\Policies;

use App\Models\Cliente;
use App\Models\User;

class ClientePolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Admin y recepcionista pueden ver el listado
    }

    public function view(User $user, Cliente $cliente): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true; // Ambos pueden registrar clientes nuevos
    }

    public function update(User $user, Cliente $cliente): bool
    {
        return true; // Ambos pueden editar datos de clientes
    }

    public function delete(User $user, Cliente $cliente): bool
    {
        return $user->isAdmin(); // Solo admin puede eliminar un cliente
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin(); // Solo admin puede eliminar varios seleccionados
    }
}