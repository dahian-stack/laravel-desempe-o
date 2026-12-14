<?php

namespace App\Http\Requests\Api\V2;

use Illuminate\Foundation\Http\FormRequest;

class StoreEscenaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'ID_produccion' => [
                'required',
                'integer',
                'exists:produccion,ID_produccion',
            ],

            'Descripcion' => [
                'required',
                'string',
            ],

            'Tiempo_estimado' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'Complejidad' => [
                'nullable',
                'string',
                'max:100',
            ],

            'Necesidades_especiales' => [
                'nullable',
                'string',
            ],

            'Estado' => [
                'required',
                'string',
                'max:50',
            ],
        ];
    }
}
