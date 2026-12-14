<?php

namespace App\Http\Requests\Api\V2;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePersonalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'Nombres' => ['sometimes','required','string','max:100'],
            'Apellidos' => ['sometimes','required','string','max:100'],
            'Especialidad' => ['sometimes','nullable','string','max:100'],
            'Experiencia' => ['sometimes','nullable','string'],
            'Portafolio' => ['sometimes','nullable','string'],
            'Disponibilidad' => ['sometimes','nullable','string','max:50'],
            'Tarifa' => ['sometimes','nullable','numeric','min:0'],
            'Contacto' => ['sometimes','nullable','string','max:100'],
        ];
    }
}
