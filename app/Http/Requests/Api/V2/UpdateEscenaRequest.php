<?php

namespace App\Http\Requests\Api\V2;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEscenaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'ID_produccion' => [
                'sometimes',
                'required',
                'integer',
                'exists:produccion,ID_produccion',
            ],

            'Descripcion' => [
                'sometimes',
                'required',
                'string',
            ],

            'Tiempo_estimado' => [
                'sometimes',
                'nullable',
                'numeric',
                'min:0',
            ],

            'Complejidad' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],

            'Necesidades_especiales' => [
                'sometimes',
                'nullable',
                'string',
            ],

            'Estado' => [
                'sometimes',
                'required',
                'string',
                'max:50',
            ],
        ];
    }
}
