<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProduccionesResumenSheet implements FromArray, WithTitle, WithColumnWidths, WithStyles
{
    public function columnWidths(): array
{
    return [
        'A' => 38,
        'B' => 22,
    ];
}

    public function styles(Worksheet $sheet): array
{
    return [
        1 => [
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '7046A5'],
            ],
        ],
        2 => [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '9670C5'],
            ],
        ],
        8 => [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '9670C5'],
            ],
        ],
    ];
}
    public function __construct(private array $filtros = [])
    {
    }

    public function array(): array
    {
        $producciones = ProduccionesReporteQuery::consulta($this->filtros)->get();

        $filas = [
            ['RESUMEN DE PRODUCCIONES MEDIAPRO', ''],
            ['Indicador', 'Valor'],
            ['Total de producciones', $producciones->count()],
            ['Presupuesto inicial total', (float) $producciones->sum('Presupuesto_inicial')],
            ['Presupuesto gastado total', (float) $producciones->sum('Presupuesto_gastado')],
            ['Presupuesto disponible', (float) ($producciones->sum('Presupuesto_inicial') - $producciones->sum('Presupuesto_gastado'))],
            ['', ''],
            ['Producciones por estado', 'Cantidad'],
        ];

        foreach ($producciones->groupBy(fn ($p) => $p->Estado ?: 'Sin estado')->sortKeys() as $estado => $grupo) {
            $filas[] = [$estado, $grupo->count()];
        }

        return $filas;
    }

    public function title(): string
    {
        return 'Resumen';
    }
}
