<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V2\ProduccionResource;
use App\Models\Produccion;
use Illuminate\Http\Request;

/**
 * @group v2 · Producciones
 *
 * Versión 2 del listado de producciones. No reemplaza a la v1: las dos
 * versiones conviven y los clientes viejos siguen funcionando igual.
 */
class ProduccionController extends Controller
{
    private const COLUMNAS_ORDEN = [
        'id' => 'ID_produccion',
        'titulo' => 'Titulo',
        'presupuesto' => 'Presupuesto_inicial',
        'fecha_inicio' => 'Fecha_inicio',
        'fecha_fin' => 'Fecha_fin',
    ];

    private function consulta(Request $request)
    {
        $query = Produccion::with('cliente');

        if ($request->filled('buscar')) {
            $query->where('Titulo', 'like', '%' . $request->input('buscar') . '%');
        }

        $filtros = [
            'estado' => 'Estado',
            'etapa' => 'Etapa',
            'tipo' => 'Tipo',
            'cliente_id' => 'ID_cliente',
        ];

        foreach ($filtros as $parametro => $columna) {
            if ($request->filled($parametro)) {
                $query->where($columna, $request->input($parametro));
            }
        }

        if ($request->filled('desde')) {
            $query->whereDate('Fecha_inicio', '>=', $request->input('desde'));
        }

        if ($request->filled('hasta')) {
            $query->whereDate('Fecha_inicio', '<=', $request->input('hasta'));
        }

        $orden = (string) $request->input('sort', '-id');
        $direccion = str_starts_with($orden, '-') ? 'desc' : 'asc';
        $campo = ltrim($orden, '-');

        $query->orderBy(self::COLUMNAS_ORDEN[$campo] ?? 'ID_produccion', $direccion);

        return $query;
    }

    /**
     * Listado de producciones (contrato v2).
     *
     * @queryParam per_page int Registros por página, de 1 a 100. Example: 15
     * @queryParam page int Número de página. Example: 1
     * @queryParam buscar string Busca en el título. Example: documental
     * @queryParam estado string Filtra por estado. Example: Activa
     * @queryParam etapa string Filtra por etapa. Example: Rodaje
     * @queryParam tipo string Filtra por tipo. Example: Largometraje
     * @queryParam cliente_id int Filtra por cliente. Example: 3
     * @queryParam desde date Fecha de inicio mínima (AAAA-MM-DD). Example: 2026-01-01
     * @queryParam hasta date Fecha de inicio máxima (AAAA-MM-DD). Example: 2026-12-31
     * @queryParam sort string Orden: id, titulo, presupuesto, fecha_inicio, fecha_fin. Example: -fecha_inicio
     */
    public function index(Request $request)
    {
        $porPagina = (int) $request->input('per_page', 15);
        $porPagina = max(1, min($porPagina, 100));

        $pagina = $this->consulta($request)->paginate($porPagina);

        return response()->json([
            'version' => '2.0',
            'data' => ProduccionResource::collection($pagina->items())->resolve(),
            'pagination' => [
                'page' => $pagina->currentPage(),
                'per_page' => $pagina->perPage(),
                'total' => $pagina->total(),
                'last_page' => $pagina->lastPage(),
                'has_more' => $pagina->hasMorePages(),
            ],
            'meta' => [
                'generated_at' => now()->toIso8601String(),
                'filters' => $request->only(['buscar', 'estado', 'etapa', 'tipo', 'cliente_id', 'desde', 'hasta']),
            ],
        ]);
    }

    /**
     * Detalle de una producción con el contrato v2.
     */
    public function show($id)
    {
        $produccion = Produccion::with('cliente')->findOrFail($id);

        return response()->json([
            'version' => '2.0',
            'data' => (new ProduccionResource($produccion))->resolve(),
        ]);
    }
}
