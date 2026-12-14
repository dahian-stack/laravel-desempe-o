<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V2\StorePlanRodajeRequest;
use App\Http\Requests\Api\V2\UpdatePlanRodajeRequest;
use App\Http\Resources\Api\V2\PlanRodajeResource;
use App\Models\PlanRodaje;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PlanRodajeController extends Controller
{
    use AuthorizesRequests;

    private function query(): \Illuminate\Database\Eloquent\Builder
    {
        return PlanRodaje::query()->with(['produccion', 'localizacion', 'personal']);
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', PlanRodaje::class);
        $perPage = min(max($request->integer('per_page', 10), 1), 100);
        $query = $this->query();

        foreach (['ID_produccion', 'ID_localizacion', 'ID_personal'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->input($filter));
            }
        }
        if ($request->filled('Fecha')) {
            $query->whereDate('Fecha', $request->input('Fecha'));
        }

        $page = $query->orderByDesc('ID_plan')->paginate($perPage)->withQueryString();

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'data' => $page->getCollection()
                ->map(fn (PlanRodaje $plan) => (new PlanRodajeResource($plan))->resolve($request))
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

    public function store(StorePlanRodajeRequest $request): JsonResponse
    {
        $this->authorize('create', PlanRodaje::class);
        $plan = PlanRodaje::create($request->validated())->load(['produccion', 'localizacion', 'personal']);

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'message' => 'Plan de rodaje creado correctamente.',
            'data' => (new PlanRodajeResource($plan))->resolve($request),
        ], 201);
    }

    public function show(string $id, Request $request): JsonResponse
    {
        $plan = $this->query()->findOrFail($id);
        $this->authorize('view', $plan);

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'data' => (new PlanRodajeResource($plan))->resolve($request),
        ]);
    }

    public function update(UpdatePlanRodajeRequest $request, string $id): JsonResponse
    {
        $plan = $this->query()->findOrFail($id);
        $this->authorize('update', $plan);
        $plan->update($request->validated());
        $plan->load(['produccion', 'localizacion', 'personal']);

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'message' => 'Plan de rodaje actualizado correctamente.',
            'data' => (new PlanRodajeResource($plan))->resolve($request),
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $plan = PlanRodaje::findOrFail($id);
        $this->authorize('delete', $plan);
        $plan->delete();

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'message' => 'Plan de rodaje eliminado correctamente.',
            'data' => null,
        ]);
    }
}
