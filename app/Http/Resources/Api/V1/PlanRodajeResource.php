<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\PlanRodaje
 */

class PlanRodajeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ID_plan,

            'produccion' => $this->whenLoaded('produccion', function () {
                return [
                    'id' => $this->produccion?->ID_produccion,
                    'titulo' => $this->produccion?->Titulo,
                ];
            }),

            'localizacion' => $this->whenLoaded('localizacion', function () {
                return [
                    'id' => $this->localizacion?->ID_localizacion,
                    'nombre' => $this->localizacion?->Nombre,
                    'direccion' => $this->localizacion?->Direccion,
                    'tipo' => $this->localizacion?->Tipo,
                ];
            }),

            'personal' => $this->whenLoaded('personal', function () {
                return [
                    'id' => $this->personal?->ID_personal,
                    'nombres' => $this->personal?->Nombres,
                    'apellidos' => $this->personal?->Apellidos,
                    'especialidad' => $this->personal?->Especialidad,
                ];
            }),

            'fecha' => $this->Fecha,
            'hora_inicio' => $this->Hora_inicio,
            'hora_fin' => $this->Hora_fin,
            'eficiencia' => $this->Eficiencia,
            'requerimientos' => $this->Requerimientos,
            'plan_contingencia' => $this->Plan_contingencia,
        ];
    }
}