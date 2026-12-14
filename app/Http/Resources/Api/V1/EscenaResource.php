<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Escena */
class EscenaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ID_escena,
            'produccion' => $this->whenLoaded('produccion', fn () => $this->produccion ? [
                'id' => $this->produccion->ID_produccion, 'titulo' => $this->produccion->Titulo,
            ] : null),
            'descripcion' => $this->Descripcion,
            'tiempo_estimado' => $this->Tiempo_estimado,
            'complejidad' => $this->Complejidad,
            'necesidades_especiales' => $this->Necesidades_especiales,
            'estado' => $this->Estado,
        ];
    }
}
