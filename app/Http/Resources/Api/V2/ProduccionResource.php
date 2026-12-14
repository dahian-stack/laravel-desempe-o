<?php

namespace App\Http\Resources\Api\V2;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Produccion */
class ProduccionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ID_produccion,
            'titulo' => $this->Titulo,
            'tipo' => $this->Tipo,
            'genero' => $this->Genero,
            'estado' => $this->Estado,
            'etapa' => $this->Etapa,
            'presupuesto' => [
                'inicial' => $this->Presupuesto_inicial,
                'gastado' => $this->Presupuesto_gastado,
                'estado' => $this->Estado_presupuesto,
            ],
            'fecha_inicio' => $this->Fecha_inicio,
            'fecha_fin' => $this->Fecha_fin,
            'duracion_estimada' => $this->Duracion_estimada,
            'cliente' => $this->whenLoaded('cliente', fn () => $this->cliente ? [
                'id' => $this->cliente->ID_cliente,
                'nombre' => $this->cliente->Nombre,
                'tipo' => $this->cliente->Tipo,
            ] : null),
            'escenas' => EscenaResource::collection($this->whenLoaded('escenas')),
            'planes_rodaje' => PlanRodajeResource::collection($this->whenLoaded('planesRodaje')),
        ];
    }
}
