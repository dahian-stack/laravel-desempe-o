<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLocalizacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'Nombre' => ['sometimes','required','string','max:100'],
            'Direccion' => ['sometimes','required','string','max:150'],
            'Coordenadas' => ['sometimes','nullable','string','max:100'],
            'Tipo' => ['sometimes','nullable','string','max:50'],
            'Propietario' => ['sometimes','nullable','string','max:100'],
            'Caracteristicas' => ['sometimes','nullable','string'],
            'Permisos' => ['sometimes','nullable','string'],
            'Estado' => ['sometimes','nullable','string','max:50'],
            'Costo' => ['sometimes','nullable','numeric','min:0'],
            'Limitaciones' => ['sometimes','nullable','string'],
            'Facilidades' => ['sometimes','nullable','string'],
            'Accesibilidad' => ['sometimes','nullable','string'],
        ];
    }
}
