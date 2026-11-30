<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StorePlanRodajeRequest;
use App\Http\Requests\Api\V1\UpdatePlanRodajeRequest;
use App\Http\Resources\Api\V1\PlanRodajeResource;
use App\Models\PlanRodaje;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PlanRodajeController extends Controller
{
    use AuthorizesRequests;

    /**
     * Listar planes de rodaje con filtros y paginación.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', PlanRodaje::class);

        $query = PlanRodaje::with([
            'produccion',
            'localizacion',
            'personal',
        ]);

        if ($request->filled('ID_produccion')) {
            $query->where('ID_produccion', $request->ID_produccion);
        }

        if ($request->filled('ID_localizacion')) {
            $query->where('ID_localizacion', $request->ID_localizacion);
        }

        if ($request->filled('ID_personal')) {
            $query->where('ID_personal', $request->ID_personal);
        }

        if ($request->filled('Fecha')) {
            $query->whereDate('Fecha', $request->Fecha);
        }

        $planes = $query
            ->orderBy('ID_plan', 'desc')
            ->paginate(10)
            ->withQueryString();

        return PlanRodajeResource::collection($planes);
    }

    /**
     * Registrar un nuevo plan de rodaje.
     */
    public function store(StorePlanRodajeRequest $request)
    {
        $this->authorize('create', PlanRodaje::class);

        $plan = PlanRodaje::create($request->validated());

        $plan->load([
            'produccion',
            'localizacion',
            'personal',
        ]);

        return (new PlanRodajeResource($plan))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Mostrar un plan de rodaje específico.
     */
    public function show(string $id)
    {
        $plan = PlanRodaje::with([
            'produccion',
            'localizacion',
            'personal',
        ])->findOrFail($id);

        $this->authorize('view', $plan);

        return new PlanRodajeResource($plan);
    }

    /**
     * Actualizar un plan de rodaje.
     */
    public function update(UpdatePlanRodajeRequest $request, string $id)
    {
        $plan = PlanRodaje::findOrFail($id);

        $this->authorize('update', $plan);

        $plan->update($request->validated());

        $plan->load([
            'produccion',
            'localizacion',
            'personal',
        ]);

        return new PlanRodajeResource($plan);
    }

    /**
     * Eliminar un plan de rodaje.
     */
    public function destroy(string $id)
    {
        $plan = PlanRodaje::findOrFail($id);

        $this->authorize('delete', $plan);

        $plan->delete();

        return response()->json([
            'message' => 'Plan de rodaje eliminado correctamente.',
        ], 200);
    }
}
