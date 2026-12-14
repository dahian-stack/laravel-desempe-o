<?php

namespace App\Http\Requests\Api\V2;

use Illuminate\Foundation\Http\FormRequest;

class StoreProduccionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'ID_cliente' => ['required', 'integer', 'exists:cliente,ID_cliente'],
            'Titulo' => ['required', 'string', 'max:255'],
            'Tipo' => ['nullable', 'string', 'max:50'],
            'Genero' => ['nullable', 'string', 'max:50'],
            'Presupuesto_inicial' => ['nullable', 'numeric', 'min:0'],
            'Estado_presupuesto' => ['nullable', 'string', 'max:50'],
            'Fecha_inicio' => ['nullable', 'date'],
            'Fecha_fin' => ['nullable', 'date', 'after_or_equal:Fecha_inicio'],
            'Duracion_estimada' => ['nullable', 'integer', 'min:0'],
            'Etapa' => ['nullable', 'string', 'max:50'],
            'Estado' => ['nullable', 'string', 'max:50'],
        ];
    }
}
