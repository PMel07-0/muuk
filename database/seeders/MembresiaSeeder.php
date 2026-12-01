<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Membresia;
use App\Models\TipoMembresia;
use Illuminate\Support\Carbon;

class MembresiaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Mir - Mensual (Vigente: 20-Nov a 20-Dic 2026)
        $tipo = TipoMembresia::find(1); 
        $fechaInicio = Carbon::parse('2026-11-20');

        Membresia::firstOrCreate([
            'cliente_idCliente' => 1,
            'tipoMembresia_idTipoMembresia' => $tipo->idTipoMembresia,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaInicio->copy()->addDays($tipo->duracion_dias),
            'pago' => $tipo->costo,
            'vigencia' => 'Vigente',
        ]);

        // 2. Naye - Trimestral (Vigente: 15-Sep a 14-Dic 2026 aprox.)
        $tipo = TipoMembresia::find(2); 
        $fechaInicio = Carbon::parse('2026-09-15');

        Membresia::firstOrCreate([
            'cliente_idCliente' => 2,
            'tipoMembresia_idTipoMembresia' => $tipo->idTipoMembresia,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaInicio->copy()->addDays($tipo->duracion_dias),
            'pago' => $tipo->costo,
            'vigencia' => 'Vigente',
        ]);

        // 3. Max - Semestral (Vigente: 15-Jul 2026 a Ene 2027)
        $tipo = TipoMembresia::find(3);
        $fechaInicio = Carbon::parse('2026-07-15');

        Membresia::firstOrCreate([
            'cliente_idCliente' => 3,
            'tipoMembresia_idTipoMembresia' => $tipo->idTipoMembresia,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaInicio->copy()->addDays($tipo->duracion_dias),
            'pago' => $tipo->costo,
            'vigencia' => 'Vigente',
        ]);

        // 4. Pao - Anual (VENCIDA: 01-Mar 2025 a Mar 2026)
        $tipo = TipoMembresia::find(4);
        $fechaInicio = Carbon::parse('2025-03-01');

        Membresia::firstOrCreate([
            'cliente_idCliente' => 4,
            'tipoMembresia_idTipoMembresia' => $tipo->idTipoMembresia,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaInicio->copy()->addDays($tipo->duracion_dias),
            'pago' => $tipo->costo,
            'vigencia' => 'Vencida',
        ]);

        // 5. Fer - Anual (Vigente: 10-Ene 2026 a Ene 2027)
        $tipo = TipoMembresia::find(4); 
        $fechaInicio = Carbon::parse('2026-01-10');

        Membresia::firstOrCreate([
            'cliente_idCliente' => 5,
            'tipoMembresia_idTipoMembresia' => $tipo->idTipoMembresia,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaInicio->copy()->addDays($tipo->duracion_dias),
            'pago' => $tipo->costo,
            'vigencia' => 'Vigente',
        ]);
    }
}