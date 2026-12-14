<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreEscenaRequest;
use App\Http\Requests\Api\V1\UpdateEscenaRequest;
use App\Http\Resources\Api\V1\EscenaResource;
use App\Models\Escena;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class EscenaController extends Controller
{
    use AuthorizesRequests;

    /**
     * Listar escenas.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Escena::class);

        $query = Escena::with('produccion');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $query->where(function ($q) use ($buscar) {
                $q->where('Descripcion', 'like', "%{$buscar}%")
                  ->orWhere('Necesidades_especiales', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('ID_produccion')) {
            $query->where('ID_produccion', $request->ID_produccion);
        }

        if ($request->filled('Estado')) {
            $query->where('Estado', $request->Estado);
        }

        $escenas = $query
            ->orderBy('ID_escena', 'desc')
            ->paginate(10);

        return EscenaResource::collection($escenas);
    }

    /**
     * Crear una escena.
     */
    public function store(StoreEscenaRequest $request)
    {
        $this->authorize('create', Escena::class);

        $escena = Escena::create($request->validated());

        $escena->load('produccion');

        return (new EscenaResource($escena))
            ->additional([
                'message' => 'Escena creada correctamente.'
            ])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Mostrar una escena.
     */
    public function show(Escena $escena)
    {
        $this->authorize('view', $escena);

        $escena->load('produccion');

        return new EscenaResource($escena);
    }

    /**
     * Actualizar una escena.
     */
    public function update(UpdateEscenaRequest $request, Escena $escena)
    {
        $this->authorize('update', $escena);

        $escena->update($request->validated());

        $escena->load('produccion');

        return (new EscenaResource($escena))
            ->additional([
                'message' => 'Escena actualizada correctamente.'
            ]);
    }

    /**
     * Eliminar una escena.
     */
    public function destroy(Escena $escena)
    {
        $this->authorize('delete', $escena);

        $escena->delete();

        return response()->json([
            'message' => 'Escena eliminada correctamente.'
        ]);
    }
}
