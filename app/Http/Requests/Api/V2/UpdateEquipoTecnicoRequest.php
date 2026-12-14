<?php

namespace App\Http\Requests\Api\V2;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEquipoTecnicoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'Categoria' => ['sometimes','required','string','max:50'],
            'Modelo' => ['sometimes','nullable','string','max:50'],
            'Caracteristicas' => ['sometimes','nullable','string'],
            'Fecha_adquisicion' => ['sometimes','nullable','date'],
            'Valor' => ['sometimes','nullable','numeric','min:0'],
            'Estado' => ['sometimes','nullable','string','max:50'],
            'Disponibilidad' => ['sometimes','nullable','string','max:50'],
            'Seguro' => ['sometimes','nullable','string','max:50'],
            'Proximo_mantenimiento' => ['sometimes','nullable','date'],
            'Estado_mantenimiento' => ['sometimes','nullable','string','max:50'],
        ];
    }
}
