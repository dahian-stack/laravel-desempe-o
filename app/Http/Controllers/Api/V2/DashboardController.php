<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Produccion;
use App\Models\PlanRodaje;
use App\Models\Escena;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function resumen(): JsonResponse
    {
        $clientes = Cliente::count();
        $producciones = Produccion::count();
        $planes = PlanRodaje::count();
        $escenas = Escena::count();

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'data' => [
                'totals' => [
                    'clients' => $clientes,
                    'productions' => $producciones,
                    'shooting_plans' => $planes,
                    'scenes' => $escenas,
                ],
                'budget' => [
                    'initial' => (float) Produccion::sum('Presupuesto_inicial'),
                    'spent' => (float) Produccion::sum('Presupuesto_gastado'),
                ],
                // Alias temporal para la pantalla móvil existente.
                'total_clientes' => $clientes,
                'total_producciones' => $producciones,
                'total_planes_rodaje' => $planes,
                'total_escenas' => $escenas,
            ],
        ]);
    }
}
