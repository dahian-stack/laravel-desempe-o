<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\Concerns\ManagesCatalogResource;
use App\Models\Personal;

class PersonalController extends Controller
{
    use ManagesCatalogResource;
    protected const MODEL = Personal::class;
    protected const KEY = 'ID_personal';
    protected const RULES = ['Nombres' => 'required|string|max:100', 'Apellidos' => 'required|string|max:100', 'Especialidad' => 'nullable|string|max:100', 'Experiencia' => 'nullable|string', 'Portafolio' => 'nullable|string', 'Disponibilidad' => 'nullable|string|max:50', 'Tarifa' => 'nullable|numeric|min:0', 'Contacto' => 'nullable|string|max:100'];
    protected const SEARCH = ['Nombres', 'Apellidos', 'Especialidad'];
    protected const FILTERS = [];
}
