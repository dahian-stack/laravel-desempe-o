<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ProduccionResource;
use Illuminate\Http\Request;

class MisProduccionesController extends Controller
{
    // Listar las producciones del cliente autenticado
    public function index(Request $request)
    {
        $cliente = $request->user()->cliente;

        if (!$cliente) {
            return response()->json([
                'message' => 'No tienes un perfil de cliente asociado.',
            ], 404);
        }

        $producciones = $cliente->producciones()
            ->with([
                'cliente',
                'escenas',
                'planesRodaje.localizacion',
                'planesRodaje.personal',
            ])
            ->orderBy('ID_produccion', 'desc')
            ->paginate(10);

        return ProduccionResource::collection($producciones);
    }

    // Consultar una producción propia
    public function show(Request $request, $id)
    {
        $cliente = $request->user()->cliente;

        if (!$cliente) {
            return response()->json([
                'message' => 'No tienes un perfil de cliente asociado.',
            ], 404);
        }

        $produccion = $cliente->producciones()
            ->with([
                'cliente',
                'escenas',
                'planesRodaje.localizacion',
                'planesRodaje.personal',
            ])
            ->findOrFail($id);

        return new ProduccionResource($produccion);
    }
}