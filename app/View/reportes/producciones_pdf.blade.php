<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de producciones MEDIAPRO</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #25213b; font-size: 10px; }
        h1 { color: #563d91; margin-bottom: 4px; }
        .meta { color: #666; margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #563d91; color: white; text-align: left; padding: 7px; }
        td { border-bottom: 1px solid #ddd; padding: 6px; }
        tr:nth-child(even) { background: #f5f3fa; }
    </style>
</head>
<body>
    <h1>MEDIAPRO — Reporte de producciones</h1>
    <div class="meta">Generado: {{ $generado->format('d/m/Y H:i') }} · Registros: {{ $producciones->count() }}</div>
    <table>
        <thead><tr><th>ID</th><th>Producción</th><th>Cliente</th><th>Tipo</th><th>Estado</th><th>Etapa</th><th>Presupuesto inicial</th><th>Gastado</th><th>Inicio</th></tr></thead>
        <tbody>
        @forelse($producciones as $p)
            <tr>
                <td>{{ $p->ID_produccion }}</td><td>{{ $p->Titulo }}</td><td>{{ $p->cliente?->Nombre ?? '—' }}</td>
                <td>{{ $p->Tipo }}</td><td>{{ $p->Estado }}</td><td>{{ $p->Etapa }}</td>
                <td>{{ number_format((float) $p->Presupuesto_inicial, 2) }}</td><td>{{ number_format((float) $p->Presupuesto_gastado, 2) }}</td>
                <td>{{ $p->Fecha_inicio }}</td>
            </tr>
        @empty
            <tr><td colspan="9">No hay producciones para los filtros seleccionados.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
