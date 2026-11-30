<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StorePlanRodajeRequest;
use App\Http\Requests\Api\V1\UpdatePlanRodajeRequest;
use App\Http\Resources\Api\V1\PlanRodajeResource;
use App\Models\PlanRodaje;
use Illuminate\Http\Request;

class PlanRodajeController extends Controller
{
    /**
     * Listar planes de rodaje con filtros y paginación.
     */
    public function index(Request $request)
    {
        $query = PlanRodaje::with([
            'produccion',
            'localizacion',
            'personal',
        ]);

        // Filtrar por producción.
        if ($request->filled('ID_produccion')) {
            $query->where('ID_produccion', $request->ID_produccion);
        }

        // Filtrar por localización.
        if ($request->filled('ID_localizacion')) {
            $query->where('ID_localizacion', $request->ID_localizacion);
        }

        // Filtrar por personal.
        if ($request->filled('ID_personal')) {
            $query->where('ID_personal', $request->ID_personal);
        }

        // Filtrar por fecha.
        if ($request->filled('Fecha')) {
            $query->whereDate('Fecha', $request->Fecha);
        }

        // Ordenar y paginar.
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

        return new PlanRodajeResource($plan);
    }

    /**
     * Actualizar un plan de rodaje.
     */
    public function update(UpdatePlanRodajeRequest $request, string $id)
    {
        $plan = PlanRodaje::findOrFail($id);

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

        $plan->delete();

        return response()->json([
            'message' => 'Plan de rodaje eliminado correctamente.',
        ], 200);
    }
}
