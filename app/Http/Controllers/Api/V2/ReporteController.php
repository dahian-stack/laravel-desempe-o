<?php

namespace App\Http\Controllers\Api\V2;

use App\Exports\ProduccionesExport;
use App\Exports\ProduccionesReporteQuery;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    private function filtros(Request $request): array
    {
        return $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
            'estado' => ['nullable', 'string', 'max:50'],
            'tipo' => ['nullable', 'string', 'max:80'],
        ]);
    }

    public function excel(Request $request)
    {
        $filtros = $this->filtros($request);

        return Excel::download(
            new ProduccionesExport($filtros),
            'mediapro-producciones-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    public function pdf(Request $request)
    {
        $filtros = $this->filtros($request);
        $producciones = ProduccionesReporteQuery::consulta($filtros)
            ->with('cliente')
            ->orderByDesc('ID_produccion')
            ->get();

        $resumen = [
            'total' => $producciones->count(),
            'presupuesto_inicial' => (float) $producciones->sum('Presupuesto_inicial'),
            'presupuesto_gastado' => (float) $producciones->sum('Presupuesto_gastado'),
            'presupuesto_disponible' => (float) (
                $producciones->sum('Presupuesto_inicial') - $producciones->sum('Presupuesto_gastado')
            ),
            'por_estado' => $producciones
                ->groupBy(fn ($p) => $p->Estado ?: 'Sin estado')
                ->map(fn ($grupo) => $grupo->count()),
        ];

        $pdf = Pdf::loadView('reportes.producciones_pdf', [
            'producciones' => $producciones,
            'filtros' => $filtros,
            'resumen' => $resumen,
            'generado' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('mediapro-producciones-' . now()->format('Ymd-His') . '.pdf');
    }
}
