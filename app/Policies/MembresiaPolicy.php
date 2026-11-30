<?php

namespace App\Policies;

use App\Models\Membresia;
use App\Models\User;

class MembresiaPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Admin y recepcionista pueden ver las membresías
    }

    public function view(User $user, Membresia $membresia): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true; // Ambos pueden asignar/registrar membresías a clientes
    }

    public function update(User $user, Membresia $membresia): bool
    {
        return true; // Ambos pueden renovar o actualizar estados de membresía
    }

    public function delete(User $user, Membresia $membresia): bool
    {
        return $user->isAdmin(); // Solo el administrador puede eliminar registros
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin(); // Oculta el borrado masivo para recepcionista
    }
}