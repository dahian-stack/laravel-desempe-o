<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ProduccionesExport implements Export, WithMultipleSheets
{
    public function __construct(private array $filtros = [])
    {
    }

    public function sheets(): array
    {
        return [
            new ProduccionesResumenSheet($this->filtros),
            new ProduccionesHistorialSheet($this->filtros),
        ];
    }
}
