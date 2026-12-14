<?php

namespace App\Http\Requests\Api\V2;

use Illuminate\Foundation\Http\FormRequest;

class StoreLocalizacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
'Nombre' => ['required','string','max:100'],
            'Direccion' => ['required','string','max:150'],
            'Coordenadas' => ['nullable','string','max:100'],
            'Tipo' => ['nullable','string','max:50'],
            'Propietario' => ['nullable','string','max:100'],
            'Caracteristicas' => ['nullable','string'],
            'Permisos' => ['nullable','string'],
            'Estado' => ['nullable','string','max:50'],
            'Costo' => ['nullable','numeric','min:0'],
            'Limitaciones' => ['nullable','string'],
            'Facilidades' => ['nullable','string'],
            'Accesibilidad' => ['nullable','string'],
        ];
    }
}
