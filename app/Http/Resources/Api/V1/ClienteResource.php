<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Cliente
 */

class ClienteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ID_cliente,

            'nombre' => $this->Nombre,
            'tipo' => $this->Tipo,
            'contacto' => $this->Contacto,

            'producciones' => $this->whenLoaded('producciones', function () {
                return $this->producciones->map(function ($produccion) {
                    return [
                        'id' => $produccion->ID_produccion,
                        'titulo' => $produccion->Titulo,
                        'tipo' => $produccion->Tipo,
                        'estado' => $produccion->Estado,
                        'etapa' => $produccion->Etapa,
                    ];
                });
            }),

            'total_producciones' => $this->when(
                isset($this->producciones_count),
                $this->producciones_count
            ),
        ];
    }
}