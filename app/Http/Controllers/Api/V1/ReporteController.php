<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Produccion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * @group v1 · Reportes
 *
 * Exportables de producciones en Excel y PDF con filtros. Solo administradores.
 * Los filtros disponibles son: buscar, estado, etapa, tipo, cliente_id,
 * desde y hasta (fechas de inicio en formato AAAA-MM-DD).
 */
class ReporteController extends Controller
{
    private function consulta(Request $request)
    {
        $query = Produccion::with('cliente')->orderBy('ID_produccion', 'desc');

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

        return $query;
    }

    private function filtros(Request $request): array
    {
        return $request->only(['buscar', 'estado', 'etapa', 'tipo', 'cliente_id', 'desde', 'hasta']);
    }

    /**
     * Descargar el reporte en Excel (historial + resumen de indicadores).
     */
    public function excel(Request $request)
    {
        if (!class_exists(Spreadsheet::class)) {
            return response()->json([
                'message' => 'Falta la libreria de Excel. Ejecuta: composer require phpoffice/phpspreadsheet',
            ], 503);
        }

        $producciones = $this->consulta($request)->get();

        $libro = new Spreadsheet();
        $hoja = $libro->getActiveSheet();
        $hoja->setTitle('Producciones');

        $hoja->fromArray([
            'ID', 'Titulo', 'Cliente', 'Tipo', 'Genero', 'Estado', 'Etapa',
            'Presupuesto inicial', 'Presupuesto gastado', '% usado', 'Fecha inicio', 'Fecha fin',
        ], null, 'A1');

        $fila = 2;

        foreach ($producciones as $produccion) {
            $inicial = (float) $produccion->Presupuesto_inicial;
            $gastado = (float) $produccion->Presupuesto_gastado;
            $porcentaje = $inicial > 0 ? round(($gastado / $inicial) * 100, 2) : 0;

            $hoja->fromArray([
                $produccion->ID_produccion,
                $produccion->Titulo,
                optional($produccion->cliente)->Nombre ?? 'Sin cliente',
                $produccion->Tipo,
                $produccion->Genero,
                $produccion->Estado,
                $produccion->Etapa,
                $inicial,
                $gastado,
                $porcentaje,
                $produccion->Fecha_inicio,
                $produccion->Fecha_fin,
            ], null, 'A' . $fila);

            $fila++;
        }

        $hoja->getStyle('A1:L1')->getFont()->setBold(true);
        $hoja->freezePane('A2');

        foreach (range('A', 'L') as $columna) {
            $hoja->getColumnDimension($columna)->setAutoSize(true);
        }

        $resumen = $libro->createSheet();
        $resumen->setTitle('Resumen');

        $resumen->fromArray([
            ['Reporte de producciones'],
            ['Generado', now()->format('Y-m-d H:i')],
            ['Filtros', json_encode($this->filtros($request), JSON_UNESCAPED_UNICODE)],
            [],
            ['Total de producciones', $producciones->count()],
            ['Presupuesto inicial total', (float) $producciones->sum('Presupuesto_inicial')],
            ['Presupuesto gastado total', (float) $producciones->sum('Presupuesto_gastado')],
            [],
            ['Estado', 'Cantidad', 'Presupuesto inicial'],
        ], null, 'A1');

        $fila = 10;

        foreach ($producciones->groupBy('Estado') as $estado => $grupo) {
            $resumen->fromArray([
                $estado ?: 'Sin estado',
                $grupo->count(),
                (float) $grupo->sum('Presupuesto_inicial'),
            ], null, 'A' . $fila);

            $fila++;
        }

        $resumen->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $resumen->getStyle('A9:C9')->getFont()->setBold(true);

        foreach (range('A', 'C') as $columna) {
            $resumen->getColumnDimension($columna)->setAutoSize(true);
        }

        $libro->setActiveSheetIndex(0);

        $nombre = 'producciones_' . now()->format('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($libro) {
            $escritor = new Xlsx($libro);
            $escritor->save('php://output');
        }, $nombre, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Descargar el reporte en PDF con formato de la marca.
     */
    public function pdf(Request $request)
    {
        if (!class_exists(Pdf::class)) {
            return response()->json([
                'message' => 'Falta la libreria de PDF. Ejecuta: composer require barryvdh/laravel-dompdf',
            ], 503);
        }

        $producciones = $this->consulta($request)->get();

        $pdf = Pdf::loadView('reportes.producciones_pdf', [
            'producciones' => $producciones,
            'filtros' => $this->filtros($request),
            'generado' => now(),
            'cantidad' => $producciones->count(),
            'inicial' => (float) $producciones->sum('Presupuesto_inicial'),
            'gastado' => (float) $producciones->sum('Presupuesto_gastado'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('producciones_' . now()->format('Ymd_His') . '.pdf');
    }
}
