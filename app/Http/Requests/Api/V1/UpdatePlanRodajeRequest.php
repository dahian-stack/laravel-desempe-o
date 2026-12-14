<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlanRodajeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
'ID_produccion' => ['sometimes','required','integer','exists:produccion,ID_produccion'],
            'ID_localizacion' => ['sometimes','required','integer','exists:localizacion,ID_localizacion'],
            'ID_personal' => ['sometimes','nullable','integer','exists:personal,ID_personal'],
            'Fecha' => ['sometimes','required','date'],
            'Hora_inicio' => ['sometimes','required_with:Hora_fin','date_format:H:i'],
            'Hora_fin' => ['sometimes','required_with:Hora_inicio','date_format:H:i','after:Hora_inicio'],
            'Eficiencia' => ['sometimes','nullable','string','max:50'],
            'Requerimientos' => ['sometimes','nullable','string'],
            'Plan_contingencia' => ['sometimes','nullable','string'],
        ];
    }
}
