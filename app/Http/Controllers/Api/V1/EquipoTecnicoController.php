<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\Concerns\ManagesCatalogResource;
use App\Models\EquipoTecnico;

class EquipoTecnicoController extends Controller
{
    use ManagesCatalogResource;
    protected const MODEL = EquipoTecnico::class;
    protected const KEY = 'ID_equipo';
    protected const RULES = ['Categoria' => 'required|string|max:50', 'Marca' => 'nullable|string|max:50', 'Modelo' => 'nullable|string|max:50', 'Caracteristicas' => 'nullable|string', 'Estado' => 'nullable|string|max:50', 'Disponibilidad' => 'nullable|string|max:50'];
    protected const SEARCH = ['Categoria', 'Marca', 'Modelo'];
    protected const FILTERS = ['Estado', 'Disponibilidad'];
}
