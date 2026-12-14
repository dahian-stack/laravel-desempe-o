<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Localizacion */
class LocalizacionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ID_localizacion, 'nombre' => $this->Nombre, 'direccion' => $this->Direccion,
            'coordenadas' => $this->Coordenadas, 'tipo' => $this->Tipo, 'propietario' => $this->Propietario,
            'caracteristicas' => $this->Caracteristicas, 'permisos' => $this->Permisos,
            'estado' => $this->Estado, 'costo' => $this->Costo, 'limitaciones' => $this->Limitaciones,
            'facilidades' => $this->Facilidades, 'accesibilidad' => $this->Accesibilidad,
        ];
    }
}
