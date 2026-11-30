<?php

namespace App\Policies;

use App\Models\TipoMembresia;
use App\Models\User;

class TipoMembresiaPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Ambos pueden ver el catálogo de precios/planes
    }

    public function view(User $user, TipoMembresia $tipoMembresia): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin(); // Solo admin crea nuevos planes
    }

    public function update(User $user, TipoMembresia $tipoMembresia): bool
    {
        return $user->isAdmin(); // Solo admin cambia precios o duración
    }

    public function delete(User $user, TipoMembresia $tipoMembresia): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin(); // Oculta el botón de borrado masivo
    }
}