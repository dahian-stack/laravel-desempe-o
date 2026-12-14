<?php

namespace App\Http\Requests\Api\V2;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProduccionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'ID_cliente' => ['sometimes', 'required', 'integer', 'exists:cliente,ID_cliente'],
            'Titulo' => ['sometimes', 'required', 'string', 'max:255'],
            'Tipo' => ['sometimes', 'nullable', 'string', 'max:50'],
            'Genero' => ['sometimes', 'nullable', 'string', 'max:50'],
            'Presupuesto_inicial' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'Estado_presupuesto' => ['sometimes', 'nullable', 'string', 'max:50'],
            'Fecha_inicio' => ['sometimes', 'nullable', 'date'],
            'Fecha_fin' => ['sometimes', 'nullable', 'date', 'after_or_equal:Fecha_inicio'],
            'Duracion_estimada' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'Etapa' => ['sometimes', 'nullable', 'string', 'max:50'],
            'Estado' => ['sometimes', 'nullable', 'string', 'max:50'],
        ];
    }
}
