<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreEquipoTecnicoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
'Categoria' => ['required','string','max:50'],
            'Modelo' => ['nullable','string','max:50'],
            'Caracteristicas' => ['nullable','string'],
            'Fecha_adquisicion' => ['nullable','date'],
            'Valor' => ['nullable','numeric','min:0'],
            'Estado' => ['nullable','string','max:50'],
            'Disponibilidad' => ['nullable','string','max:50'],
            'Seguro' => ['nullable','string','max:50'],
            'Proximo_mantenimiento' => ['nullable','date'],
            'Estado_mantenimiento' => ['nullable','string','max:50'],
        ];
    }
}
