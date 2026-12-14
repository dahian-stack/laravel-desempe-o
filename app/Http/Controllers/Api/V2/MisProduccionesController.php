<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V2\ProduccionResource;
use App\Models\Produccion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MisProduccionesController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $cliente = $request->user()->cliente;

        if (!$cliente) {
            return response()->json([
                'success' => false,
                'version' => '2.0.0',
                'message' => 'No tienes un perfil de cliente asociado.',
                'data' => [],
            ], 404);
        }

        $perPage = min(max($request->integer('per_page', 10), 1), 100);
        $page = $cliente->producciones()
            ->with(['cliente', 'escenas', 'planesRodaje.localizacion', 'planesRodaje.personal'])
            ->orderByDesc('ID_produccion')
            ->paginate($perPage)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'data' => $page->getCollection()
                ->map(fn (Produccion $produccion) => (new ProduccionResource($produccion))->resolve($request))
                ->values(),
            'pagination' => [
                'page' => $page->currentPage(),
                'pages' => $page->lastPage(),
                'per_page' => $page->perPage(),
                'total_items' => $page->total(),
                'has_more' => $page->hasMorePages(),
            ],
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $cliente = $request->user()->cliente;

        if (!$cliente) {
            return response()->json([
                'success' => false,
                'version' => '2.0.0',
                'message' => 'No tienes un perfil de cliente asociado.',
                'data' => null,
            ], 404);
        }

        $produccion = $cliente->producciones()
            ->with(['cliente', 'escenas', 'planesRodaje.localizacion', 'planesRodaje.personal'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'data' => (new ProduccionResource($produccion))->resolve($request),
        ]);
    }
}
