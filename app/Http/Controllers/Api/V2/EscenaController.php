<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V2\StoreEscenaRequest;
use App\Http\Requests\Api\V2\UpdateEscenaRequest;
use App\Http\Resources\Api\V2\EscenaResource;
use App\Models\Escena;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class EscenaController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Escena::class);
        $perPage = min(max($request->integer('per_page', 10), 1), 100);
        $query = Escena::query()->with('produccion');

        if ($request->filled('buscar')) {
            $buscar = $request->input('buscar');
            $query->where(function ($subquery) use ($buscar) {
                $subquery->where('Descripcion', 'like', "%{$buscar}%")
                    ->orWhere('Necesidades_especiales', 'like', "%{$buscar}%");
            });
        }
        foreach (['ID_produccion', 'Estado'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->input($filter));
            }
        }

        $page = $query->orderByDesc('ID_escena')->paginate($perPage)->withQueryString();

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'data' => $page->getCollection()
                ->map(fn (Escena $escena) => (new EscenaResource($escena))->resolve($request))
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

    public function store(StoreEscenaRequest $request): JsonResponse
    {
        $this->authorize('create', Escena::class);
        $escena = Escena::create($request->validated())->load('produccion');

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'message' => 'Escena creada correctamente.',
            'data' => (new EscenaResource($escena))->resolve($request),
        ], 201);
    }

    public function show(string $id, Request $request): JsonResponse
    {
        $escena = Escena::with('produccion')->findOrFail($id);
        $this->authorize('view', $escena);

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'data' => (new EscenaResource($escena))->resolve($request),
        ]);
    }

    public function update(UpdateEscenaRequest $request, string $id): JsonResponse
    {
        $escena = Escena::findOrFail($id);
        $this->authorize('update', $escena);
        $escena->update($request->validated());
        $escena->load('produccion');

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'message' => 'Escena actualizada correctamente.',
            'data' => (new EscenaResource($escena))->resolve($request),
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $escena = Escena::findOrFail($id);
        $this->authorize('delete', $escena);
        $escena->delete();

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'message' => 'Escena eliminada correctamente.',
            'data' => null,
        ]);
    }
}
