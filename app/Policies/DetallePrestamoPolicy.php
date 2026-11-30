<?php

namespace App\Policies;

use App\Models\DetallePrestamo;
use App\Models\User;

class DetallePrestamoPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Admin y recepcionista pueden ver los préstamos
    }

    public function view(User $user, DetallePrestamo $detallePrestamo): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true; // Ambos pueden registrar préstamos de material
    }

    public function update(User $user, DetallePrestamo $detallePrestamo): bool
    {
        return true; // Ambos pueden marcar devoluciones o editar detalles
    }

    public function delete(User $user, DetallePrestamo $detallePrestamo): bool
    {
        return $user->isAdmin(); // Solo el administrador puede eliminar registros
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin(); // Oculta el borrado masivo para recepcionista
    }
}