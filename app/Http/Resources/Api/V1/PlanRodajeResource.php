<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\PlanRodaje */
class PlanRodajeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ID_plan,
            'produccion' => $this->whenLoaded('produccion', fn () => $this->produccion ? [
                'id' => $this->produccion->ID_produccion, 'titulo' => $this->produccion->Titulo,
            ] : null),
            'localizacion' => $this->whenLoaded('localizacion', fn () => $this->localizacion ? [
                'id' => $this->localizacion->ID_localizacion, 'nombre' => $this->localizacion->Nombre,
                'direccion' => $this->localizacion->Direccion, 'tipo' => $this->localizacion->Tipo,
            ] : null),
            'personal' => $this->whenLoaded('personal', fn () => $this->personal ? [
                'id' => $this->personal->ID_personal, 'nombres' => $this->personal->Nombres,
                'apellidos' => $this->personal->Apellidos, 'especialidad' => $this->personal->Especialidad,
            ] : null),
            'fecha' => $this->Fecha, 'hora_inicio' => $this->Hora_inicio, 'hora_fin' => $this->Hora_fin,
            'eficiencia' => $this->Eficiencia, 'requerimientos' => $this->Requerimientos,
            'plan_contingencia' => $this->Plan_contingencia,
        ];
    }
}
