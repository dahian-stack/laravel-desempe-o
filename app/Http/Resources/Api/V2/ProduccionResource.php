<?php

namespace App\Http\Resources\Api\V2;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Produccion
 */
class ProduccionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $inicial = (float) $this->Presupuesto_inicial;
        $gastado = (float) $this->Presupuesto_gastado;
        $porcentaje = $inicial > 0 ? round(($gastado / $inicial) * 100, 2) : 0;

        return [
            'id' => $this->ID_produccion,
            'titulo' => $this->Titulo,
            'tipo' => $this->Tipo,
            'genero' => $this->Genero,
            'estado' => $this->Estado,
            'etapa' => $this->Etapa,

            'presupuesto' => [
                'inicial' => $inicial,
                'gastado' => $gastado,
                'restante' => round($inicial - $gastado, 2),
                'porcentaje_usado' => $porcentaje,
                'moneda' => 'COP',
            ],

            'fechas' => [
                'inicio' => $this->iso($this->Fecha_inicio),
                'fin' => $this->iso($this->Fecha_fin),
                'dias_restantes' => $this->diasRestantes(),
            ],

            'descripcion' => $this->Descripcion,

            'cliente' => $this->whenLoaded('cliente', function () {
                return [
                    'id' => $this->cliente->ID_cliente,
                    'nombre' => $this->cliente->Nombre,
                    'tipo' => $this->cliente->Tipo,
                ];
            }),

            'alertas' => $this->alertas($porcentaje),
        ];
    }

    private function iso($valor): ?string
    {
        if (!$valor) {
            return null;
        }

        return Carbon::parse($valor)->toIso8601String();
    }

    private function diasRestantes(): ?int
    {
        if (!$this->Fecha_fin) {
            return null;
        }

        $hoy = Carbon::now()->startOfDay();
        $fin = Carbon::parse($this->Fecha_fin)->startOfDay();

        return (int) $hoy->diffInDays($fin, false);
    }

    private function alertas(float $porcentaje): array
    {
        $alertas = [];

        if ($porcentaje >= 100) {
            $alertas[] = 'presupuesto_excedido';
        } elseif ($porcentaje >= 90) {
            $alertas[] = 'presupuesto_al_limite';
        }

        $estado = strtolower((string) $this->Estado);
        $finalizada = in_array($estado, ['finalizada', 'finalizado', 'terminada', 'completada'], true);

        if (!$finalizada && $this->Fecha_fin && Carbon::parse($this->Fecha_fin)->isPast()) {
            $alertas[] = 'fecha_vencida';
        }

        return $alertas;
    }
}
