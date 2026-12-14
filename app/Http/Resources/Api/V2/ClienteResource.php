<?php

namespace App\Http\Resources\Api\V2;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Cliente */
class ClienteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ID_cliente,
            'nombre' => $this->Nombre,
            'tipo' => $this->Tipo,
            'contacto' => $this->Contacto,
            'producciones' => $this->whenLoaded('producciones', fn () => $this->producciones->map(fn ($p) => [
                'id' => $p->ID_produccion, 'titulo' => $p->Titulo, 'tipo' => $p->Tipo,
                'estado' => $p->Estado, 'etapa' => $p->Etapa,
            ])),
            'total_producciones' => $this->when(isset($this->producciones_count), $this->producciones_count),
        ];
    }
}
