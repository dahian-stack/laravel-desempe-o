<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de producciones MEDIAPRO</title>
    <style>
        @page { margin: 28px 30px; }
        body { font-family: DejaVu Sans, sans-serif; color: #25213b; font-size: 9px; }
        h1 { color: #563d91; margin: 0 0 5px; font-size: 20px; }
        h2 { color: #563d91; font-size: 12px; margin: 18px 0 7px; }
        .meta { color: #666; margin-bottom: 12px; }
        .filters { background: #f5f3fa; padding: 8px; margin-bottom: 12px; }
        .kpis { width: 100%; margin-bottom: 12px; }
        .kpis td { background: #f5f3fa; border: 1px solid #ded7ed; padding: 9px; width: 25%; }
        .kpi-label { color: #625879; font-size: 8px; }
        .kpi-value { color: #563d91; font-size: 14px; font-weight: bold; margin-top: 4px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #563d91; color: white; text-align: left; padding: 6px; }
        table.data td { border-bottom: 1px solid #ddd; padding: 5px; }
        table.data tr:nth-child(even) { background: #f5f3fa; }
        .muted { color: #777; }
    </style>
</head>
<body>
    <h1>MEDIAPRO — Reporte de producciones</h1>
    <div class="meta">
        Generado: {{ $generado->format('d/m/Y H:i') }} · Registros encontrados: {{ $resumen['total'] }}
    </div>

    <div class="filters">
        <strong>Filtros aplicados:</strong>
        Desde: {{ $filtros['desde'] ?? 'Todas las fechas' }} ·
        Hasta: {{ $filtros['hasta'] ?? 'Todas las fechas' }} ·
        Estado: {{ $filtros['estado'] ?? 'Todos' }} ·
        Tipo: {{ $filtros['tipo'] ?? 'Todos' }}
    </div>

    <table class="kpis">
        <tr>
            <td><div class="kpi-label">TOTAL PRODUCCIONES</div><div class="kpi-value">{{ $resumen['total'] }}</div></td>
            <td><div class="kpi-label">PRESUPUESTO INICIAL</div><div class="kpi-value">${{ number_format($resumen['presupuesto_inicial'], 2, ',', '.') }}</div></td>
            <td><div class="kpi-label">PRESUPUESTO GASTADO</div><div class="kpi-value">${{ number_format($resumen['presupuesto_gastado'], 2, ',', '.') }}</div></td>
            <td><div class="kpi-label">PRESUPUESTO DISPONIBLE</div><div class="kpi-value">${{ number_format($resumen['presupuesto_disponible'], 2, ',', '.') }}</div></td>
        </tr>
    </table>

    <h2>Historial de producciones</h2>
    <table class="data">
        <thead>
            <tr>
                <th>ID</th><th>Producción</th><th>Cliente</th><th>Tipo</th><th>Estado</th>
                <th>Etapa</th><th>Presupuesto inicial</th><th>Gastado</th><th>Inicio</th>
            </tr>
        </thead>
        <tbody>
        @forelse($producciones as $p)
            <tr>
                <td>{{ $p->ID_produccion }}</td>
                <td>{{ $p->Titulo }}</td>
                <td>{{ $p->cliente?->Nombre ?? '—' }}</td>
                <td>{{ $p->Tipo }}</td>
                <td>{{ $p->Estado }}</td>
                <td>{{ $p->Etapa }}</td>
                <td>${{ number_format((float) $p->Presupuesto_inicial, 2, ',', '.') }}</td>
                <td>${{ number_format((float) $p->Presupuesto_gastado, 2, ',', '.') }}</td>
                <td>{{ $p->Fecha_inicio }}</td>
            </tr>
        @empty
            <tr><td colspan="9" class="muted">No hay producciones para los filtros seleccionados.</td></tr>
        @endforelse
        </tbody>
    </table>

    <h2>Producciones por estado</h2>
    <table class="data">
        <thead><tr><th>Estado</th><th>Cantidad</th></tr></thead>
        <tbody>
        @forelse($resumen['por_estado'] as $estado => $cantidad)
            <tr><td>{{ $estado }}</td><td>{{ $cantidad }}</td></tr>
        @empty
            <tr><td colspan="2" class="muted">Sin datos para agrupar.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
