<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Prestamo extends Model
{
    protected $table = 'prestamos';
    protected $primaryKey = 'idPrestamo';

    protected $fillable = [
        'cliente_idCliente',
        'fechaPrestamo',
        'estado',
    ];

    protected static function booted(): void
    {
        static::creating(function (Prestamo $prestamo) {
            $cliente = Cliente::find($prestamo->cliente_idCliente);

            if (! $cliente?->tieneMembresiaVigente()) {
                throw ValidationException::withMessages([
                    'cliente_idCliente' => 'La membresía de este cliente está vencida. No puede solicitar préstamos.',
                ]);
            }
        });
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_idCliente', 'idCliente');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(
            DetallePrestamo::class,
            'prestamo_idPrestamo',
            'idPrestamo'
        );
    }
}