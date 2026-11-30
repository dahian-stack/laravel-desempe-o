<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Produccion;
use App\Models\PlanRodaje;
use App\Models\Escena;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * Obtener estadísticas generales de MEDIAPRO.
     */
    public function resumen(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Resumen del dashboard consultado correctamente.',

            'data' => [
                'total_clientes' => Cliente::count(),
                'total_producciones' => Produccion::count(),
                'total_planes_rodaje' => PlanRodaje::count(),
                'total_escenas' => Escena::count(),
            ],
        ], 200);
    }
}