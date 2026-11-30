<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProduccionRequest extends FormRequest
{
    /**
     * Determina si el usuario puede realizar esta petición.
     */
    public function authorize(): bool
    {
        return $this->user() !== null
            && $this->user()->role === 'admin';
    }

    /**
     * Reglas de validación para actualizar una producción.
     */
    public function rules(): array
    {
        return [
            'ID_cliente'          => ['required', 'exists:cliente,ID_cliente'],
            'Titulo'              => ['required', 'string', 'max:255'],
            'Tipo'                => ['nullable', 'string', 'max:50'],
            'Genero'              => ['nullable', 'string', 'max:50'],
            'Estado'              => ['nullable', 'string', 'max:50'],
            'Etapa'               => ['nullable', 'string', 'max:50'],
            'Presupuesto_inicial' => ['nullable', 'numeric', 'min:0'],
            'Presupuesto_gastado' => ['nullable', 'numeric', 'min:0'],
            'Fecha_inicio'        => ['nullable', 'date'],
            'Fecha_fin'           => ['nullable', 'date', 'after_or_equal:Fecha_inicio'],
            'Descripcion'         => ['nullable', 'string'],
        ];
    }
}