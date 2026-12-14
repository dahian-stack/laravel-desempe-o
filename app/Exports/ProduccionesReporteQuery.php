<?php

namespace App\Exports;

use App\Models\Produccion;
use Illuminate\Database\Eloquent\Builder;

class ProduccionesReporteQuery
{
    public static function consulta(array $filtros): Builder
    {
        return Produccion::query()
            ->when($filtros['desde'] ?? null, fn (Builder $q, $v) => $q->whereDate('Fecha_inicio', '>=', $v))
            ->when($filtros['hasta'] ?? null, fn (Builder $q, $v) => $q->whereDate('Fecha_inicio', '<=', $v))
            ->when($filtros['estado'] ?? null, fn (Builder $q, $v) => $q->where('Estado', $v))
            ->when($filtros['tipo'] ?? null, fn (Builder $q, $v) => $q->where('Tipo', $v));
    }
}
