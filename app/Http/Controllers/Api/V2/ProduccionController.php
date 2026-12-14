<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V2\StoreProduccionRequest;
use App\Http\Requests\Api\V2\UpdateProduccionRequest;
use App\Http\Resources\Api\V2\ProduccionResource;
use App\Models\Produccion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProduccionController extends Controller
{
    use AuthorizesRequests;

    private function detalleQuery()
    {
        return Produccion::query()->with([
            'cliente',
            'escenas',
            'planesRodaje.localizacion',
            'planesRodaje.personal',
        ]);
    }

    private function serializar(Produccion $produccion, Request $request): array
    {
        $item = (new ProduccionResource($produccion))->resolve($request);
        $inicial = (float) ($produccion->Presupuesto_inicial ?? 0);
        $gastado = (float) ($produccion->Presupuesto_gastado ?? 0);
        $item['presupuesto']['porcentaje_usado'] = $inicial > 0
            ? round(($gastado / $inicial) * 100, 2)
            : 0;

        return $item;
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Produccion::class);

        $perPage = min(max($request->integer('per_page', 10), 1), 100);
        $query = Produccion::query()->with('cliente');

        if ($request->filled('buscar')) {
            $query->where('Titulo', 'like', '%' . $request->input('buscar') . '%');
        }

        foreach (['Estado', 'Etapa', 'Tipo', 'ID_cliente'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->input($filter));
            }
        }

        match ($request->input('sort', 'recent')) {
            'title' => $query->orderBy('Titulo'),
            'budget' => $query->orderByDesc('Presupuesto_inicial'),
            default => $query->orderByDesc('ID_produccion'),
        };

        $page = $query->paginate($perPage)->withQueryString();

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'data' => $page->getCollection()
                ->map(fn (Produccion $produccion) => $this->serializar($produccion, $request))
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

    public function store(StoreProduccionRequest $request): JsonResponse
    {
        $this->authorize('create', Produccion::class);
        $produccion = Produccion::create($request->validated())->load('cliente');

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'message' => 'Producción creada correctamente.',
            'data' => $this->serializar($produccion, $request),
        ], 201);
    }

    public function show(string $id, Request $request): JsonResponse
    {
        $produccion = $this->detalleQuery()->findOrFail($id);
        $this->authorize('view', $produccion);

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'data' => $this->serializar($produccion, $request),
        ]);
    }

    public function update(UpdateProduccionRequest $request, string $id): JsonResponse
    {
        $produccion = Produccion::findOrFail($id);
        $this->authorize('update', $produccion);
        $produccion->update($request->validated());
        $produccion->load('cliente');

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'message' => 'Producción actualizada correctamente.',
            'data' => $this->serializar($produccion, $request),
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $produccion = Produccion::findOrFail($id);
        $this->authorize('delete', $produccion);
        $produccion->delete();

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'message' => 'Producción eliminada correctamente.',
            'data' => null,
        ]);
    }
}
