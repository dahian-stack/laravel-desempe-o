<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\Concerns\ManagesCatalogResource;
use App\Models\Localizacion;

class LocalizacionController extends Controller
{
    use ManagesCatalogResource;
    protected const MODEL = Localizacion::class;
    protected const KEY = 'ID_localizacion';
    protected const RULES = ['Nombre' => 'required|string|max:255', 'Direccion' => 'required|string|max:255', 'Coordenadas' => 'nullable|string|max:255', 'Tipo' => 'nullable|string|max:50', 'Propietario' => 'nullable|string|max:255', 'Caracteristicas' => 'nullable|string', 'Permisos' => 'nullable|string', 'Estado' => 'nullable|string|max:50', 'Costo' => 'nullable|numeric|min:0', 'Limitaciones' => 'nullable|string', 'Facilidades' => 'nullable|string', 'Accesibilidad' => 'nullable|string'];
    protected const SEARCH = ['Nombre', 'Direccion', 'Tipo'];
    protected const FILTERS = ['Tipo', 'Estado'];
}
