<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StorePersonalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
'Nombres' => ['required','string','max:100'],
            'Apellidos' => ['required','string','max:100'],
            'Especialidad' => ['nullable','string','max:100'],
            'Experiencia' => ['nullable','string'],
            'Portafolio' => ['nullable','string'],
            'Disponibilidad' => ['nullable','string','max:50'],
            'Tarifa' => ['nullable','numeric','min:0'],
            'Contacto' => ['nullable','string','max:100'],
        ];
    }
}
