<?php

namespace App\Exports;

use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProduccionesHistorialSheet implements FromCollection, WithHeadings, WithMapping, WithTitle, WithColumnWidths, WithStyles
{
    public function __construct(private array $filtros = [])
    {
    }

    public function collection(): Enumerable
    {
        return ProduccionesReporteQuery::consulta($this->filtros)
            ->with('cliente')
            ->orderByDesc('ID_produccion')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Título',
            'Cliente',
            'Tipo',
            'Género',
            'Estado',
            'Etapa',
            'Presupuesto inicial',
            'Presupuesto gastado',
            'Fecha de inicio',
        ];
    }

    public function map($produccion): array
    {
        return [
            $produccion->ID_produccion,
            $produccion->Titulo,
            $produccion->cliente?->Nombre ?? '—',
            $produccion->Tipo,
            $produccion->Genero,
            $produccion->Estado,
            $produccion->Etapa,
            (float) $produccion->Presupuesto_inicial,
            (float) $produccion->Presupuesto_gastado,
            $produccion->Fecha_inicio,
        ];
    }

    public function title(): string
    {
        return 'Historial';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 10,
            'B' => 32,
            'C' => 28,
            'D' => 18,
            'E' => 18,
            'F' => 18,
            'G' => 18,
            'H' => 22,
            'I' => 22,
            'J' => 18,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '7046A5'],
                ],
                'alignment' => [
                    'vertical' => 'center',
                    'wrapText' => true,
                ],
            ],
        ];
    }
}
