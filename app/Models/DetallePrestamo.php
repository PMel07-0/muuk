<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class DetallePrestamo extends Model
{
    protected $table = 'detalle_prestamo';
    protected $primaryKey = 'idDetallePrestamo';

    protected $fillable = [
        'prestamo_idPrestamo',
        'material_idMaterial',
        'cantidad',
        'estado',
        'estado_fisico_devuelto',
        'fechaDevolucion',
    ];

    public function prestamo(): BelongsTo
    {
        return $this->belongsTo(
            Prestamo::class,
            'prestamo_idPrestamo',
            'idPrestamo'
        );
    }

    public function material(): BelongsTo
    {   
        return $this->belongsTo(
            MaterialDeportivo::class,
            'material_idMaterial',
            'idMaterial'
        );
    }
    protected static function booted(): void
    {
        static::creating(function (DetallePrestamo $detalle) {
            $cliente = Prestamo::find($detalle->prestamo_idPrestamo)?->cliente;

            if (! $cliente?->tieneMembresiaVigente()) {
                throw ValidationException::withMessages([
                    'prestamo_idPrestamo' => 'La membresía de este cliente está vencida. No puede solicitar préstamos.',
                ]);
            }
        });
    }
}
