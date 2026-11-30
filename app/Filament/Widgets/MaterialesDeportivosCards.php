<?php

namespace App\Filament\Widgets;

use App\Models\MaterialDeportivo;
use App\Models\DetallePrestamo;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MaterialesDeportivosCards extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $materiales = MaterialDeportivo::all();

        $totalInventario = $materiales->sum('cantidad_inventario');
        $unidadesDisponibles = $materiales->sum('cantidad_disponible');
        $unidadesPrestadas = DetallePrestamo::whereIn('estado', ['Prestado', 'prestado', 'Activo', 'activo'])
            ->sum('cantidad');

        $stats = [
            Stat::make('Materiales Disponibles', $unidadesDisponibles)
                ->icon('heroicon-o-check-circle')
                ->description("De $totalInventario en inventario")
                ->color('success'),

            Stat::make('Materiales Prestados', $unidadesPrestadas)
                ->icon('heroicon-o-arrow-up-right')
                ->description('Unidades actualmente en préstamo')
                ->color('warning'),
        ];

        // Genera una tarjeta automáticamente por cada categoría registrada
        $porCategoria = $materiales->groupBy('categoria');

        foreach ($porCategoria as $categoria => $items) {
            $dispCat = $items->sum('cantidad_disponible');
            $totCat = $items->sum('cantidad_inventario');
            $prestCat = $totCat - $dispCat;

            $stats[] = Stat::make("Categoría: $categoria", "$dispCat / $totCat")
                ->icon('heroicon-o-tag')
                ->description("Disponibles: $dispCat | Prestados: $prestCat")
                ->color('primary');
        }

        return $stats;
    }
}