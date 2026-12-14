<?php

namespace App\Http\Requests\Api\V2;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'Nombre' => [
                'sometimes',
                'required',
                'string',
                'max:100',
            ],

            'Tipo' => [
                'sometimes',
                'nullable',
                'string',
                'max:50',
            ],

            'Contacto' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],
        ];
    }
}