<?php

namespace App\Http\Resources\Api\V2;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\EquipoTecnico */
class EquipoTecnicoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ID_equipo, 'categoria' => $this->Categoria, 'modelo' => $this->Modelo,
            'caracteristicas' => $this->Caracteristicas, 'fecha_adquisicion' => $this->Fecha_adquisicion,
            'valor' => $this->Valor, 'estado' => $this->Estado, 'disponibilidad' => $this->Disponibilidad,
            'seguro' => $this->Seguro, 'proximo_mantenimiento' => $this->Proximo_mantenimiento,
            'estado_mantenimiento' => $this->Estado_mantenimiento,
        ];
    }
}
