<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreProduccionRequest;
use App\Http\Requests\Api\V1\UpdateProduccionRequest;
use App\Http\Resources\Api\V1\ProduccionResource;
use App\Models\Produccion;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProduccionController extends Controller
{
    use AuthorizesRequests;

    /**
     * Listar producciones con paginación y filtros.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Produccion::class);

        $query = Produccion::with('cliente')
            ->orderBy('ID_produccion', 'desc');

        if ($request->filled('buscar')) {
            $query->where(
                'Titulo',
                'like',
                '%' . $request->input('buscar') . '%'
            );
        }

        foreach (['Estado', 'Etapa', 'Tipo', 'ID_cliente'] as $filtro) {
            if ($request->filled($filtro)) {
                $query->where($filtro, $request->input($filtro));
            }
        }

        $producciones = $query->paginate(10);

        return ProduccionResource::collection($producciones);
    }

    /**
     * Mostrar una producción específica.
     */
    public function show($id)
    {
        $produccion = Produccion::with([
            'cliente',
            'escenas',
            'planesRodaje.localizacion',
            'planesRodaje.personal',
        ])->findOrFail($id);

        $this->authorize('view', $produccion);

        return new ProduccionResource($produccion);
    }

    /**
     * Crear una producción.
     */
    public function store(StoreProduccionRequest $request)
    {
        $this->authorize('create', Produccion::class);

        $produccion = Produccion::create($request->validated());

        $produccion->load('cliente');

        return (new ProduccionResource($produccion))
            ->additional([
                'message' => 'Producción creada correctamente.',
            ])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Actualizar una producción.
     */
    public function update(
        UpdateProduccionRequest $request,
        $id
    ) {
        $produccion = Produccion::findOrFail($id);

        $this->authorize('update', $produccion);

        $produccion->update($request->validated());

        $produccion->load('cliente');

        return (new ProduccionResource($produccion))
            ->additional([
                'message' => 'Producción actualizada correctamente.',
            ]);
    }

    /**
     * Eliminar una producción.
     */
    public function destroy($id)
    {
        $produccion = Produccion::findOrFail($id);

        $this->authorize('delete', $produccion);

        $produccion->delete();

        return response()->json([
            'message' => 'Producción eliminada correctamente.',
        ], 200);
    }
}
