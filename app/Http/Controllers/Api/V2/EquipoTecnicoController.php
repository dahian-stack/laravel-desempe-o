<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\Concerns\ManagesCatalogResource;
use App\Models\EquipoTecnico;

class EquipoTecnicoController extends Controller
{
    use ManagesCatalogResource;

    protected const MODEL = EquipoTecnico::class;

    protected const KEY = 'ID_equipo';

    protected const RULES = [
        'Categoria' => 'required|string|max:50',
        'Modelo' => 'nullable|string|max:50',
        'Caracteristicas' => 'nullable|string',
        'Fecha_adquisicion' => 'nullable|date',
        'Valor' => 'nullable|numeric|min:0',
        'Estado' => 'nullable|string|max:50',
        'Disponibilidad' => 'nullable|string|max:50',
        'Seguro' => 'nullable|string|max:50',
        'Proximo_mantenimiento' => 'nullable|date',
        'Estado_mantenimiento' => 'nullable|string|max:50',
    ];

    protected const SEARCH = [
        'Categoria',
        'Modelo',
    ];

    protected const FILTERS = [
        'Estado',
        'Disponibilidad',
        'Estado_mantenimiento',
    ];
}
