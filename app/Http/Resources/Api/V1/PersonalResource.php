<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Personal */
class PersonalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ID_personal, 'nombres' => $this->Nombres, 'apellidos' => $this->Apellidos,
            'especialidad' => $this->Especialidad, 'experiencia' => $this->Experiencia,
            'portafolio' => $this->Portafolio, 'disponibilidad' => $this->Disponibilidad,
            'tarifa' => $this->Tarifa, 'contacto' => $this->Contacto,
        ];
    }
}
