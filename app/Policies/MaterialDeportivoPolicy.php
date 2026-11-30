<?php

namespace App\Policies;

use App\Models\MaterialDeportivo;
use App\Models\User;

class MaterialDeportivoPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Admin y recepcionista pueden consultar el inventario
    }

    public function view(User $user, MaterialDeportivo $materialDeportivo): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin(); // Solo el administrador da de alta nuevo inventario
    }

    public function update(User $user, MaterialDeportivo $materialDeportivo): bool
    {
        return true; // Ambos pueden editar cantidades o estatus del catálogo
    }

    public function delete(User $user, MaterialDeportivo $materialDeportivo): bool
    {
        return $user->isAdmin(); // Solo el administrador puede dar de baja / eliminar material
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin(); // Oculta el borrado masivo para recepcionista
    }
}