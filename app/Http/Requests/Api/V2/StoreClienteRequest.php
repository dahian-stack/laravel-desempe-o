<?php

namespace App\Http\Requests\Api\V2;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'Nombre' => [
                'required',
                'string',
                'max:100',
            ],

            'Tipo' => [
                'nullable',
                'string',
                'max:50',
            ],

            'Contacto' => [
                'nullable',
                'string',
                'max:100',
            ],
        ];
    }
}
