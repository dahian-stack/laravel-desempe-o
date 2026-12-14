<?php

namespace App\Http\Requests\Api\V2;

use Illuminate\Foundation\Http\FormRequest;

class StorePlanRodajeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
'ID_produccion' => ['required','integer','exists:produccion,ID_produccion'],
            'ID_localizacion' => ['required','integer','exists:localizacion,ID_localizacion'],
            'ID_personal' => ['nullable','integer','exists:personal,ID_personal'],
            'Fecha' => ['required','date'],
            'Hora_inicio' => ['required','date_format:H:i'],
            'Hora_fin' => ['required','date_format:H:i','after:Hora_inicio'],
            'Eficiencia' => ['nullable','string','max:50'],
            'Requerimientos' => ['nullable','string'],
            'Plan_contingencia' => ['nullable','string'],
        ];
    }
}
