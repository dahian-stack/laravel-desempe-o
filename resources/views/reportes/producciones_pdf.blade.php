<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de producciones</title>
    <style>
        @@page { margin: 22px 26px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1f1f24; }
        .encabezado { border-bottom: 2px solid #9862d1; padding-bottom: 8px; }
        .marca { font-size: 16px; font-weight: bold; color: #4b2a70; letter-spacing: 1px; }
        .marca span { color: #9862d1; }
        .titulo { font-size: 15px; margin-top: 4px; }
        .detalle { color: #6b6b75; font-size: 9px; margin-top: 2px; }
        .tarjetas { width: 100%; margin-top: 12px; }
        .tarjeta { display: inline-block; width: 23%; padding: 8px; border: 1px solid #e3d8f2; background: #faf6ff; }
        .tarjeta .valor { font-size: 13px; font-weight: bold; color: #4b2a70; }
        .tarjeta .etiqueta { font-size: 8px; color: #6b6b75; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        thead th { background: #f0e6fb; color: #4b2a70; font-size: 8.5px; text-align: left; padding: 5px; border-bottom: 1px solid #d9c8ee; }
        tbody td { padding: 4px 5px; border-bottom: 1px solid #ececf1; }
        .num { text-align: right; }
        .pie { margin-top: 14px; font-size: 8px; color: #6b6b75; }
    </style>
</head>
<body>
    <div class="encabezado">
        <div class="marca">MEDIA<span>PRO</span></div>
        <div class="titulo">Reporte de producciones audiovisuales</div>
        <div class="detalle">
            Generado el {{ $generado->format('d/m/Y H:i') }}
            @if (!empty($filtros))
                · Filtros: {{ collect($filtros)->map(fn ($valor, $clave) => $clave . '=' . $valor)->implode(', ') }}
            @endif
        </div>
    </div>

    <div class="tarjetas">
        <div class="tarjeta">
            <div class="valor">{{ $cantidad }}</div>
            <div class="etiqueta">Producciones</div>
        </div>
        <div class="tarjeta">
            <div class="valor">$ {{ number_format($inicial, 0, ',', '.') }}</div>
            <div class="etiqueta">Presupuesto inicial</div>
        </div>
        <div class="tarjeta">
            <div class="valor">$ {{ number_format($gastado, 0, ',', '.') }}</div>
            <div class="etiqueta">Presupuesto gastado</div>
        </div>
        <div class="tarjeta">
            <div class="valor">{{ $inicial > 0 ? number_format(($gastado / $inicial) * 100, 1, ',', '.') : 0 }} %</div>
            <div class="etiqueta">Usado</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Titulo</th>
                <th>Cliente</th>
                <th>Tipo</th>
                <th>Estado</th>
                <th>Etapa</th>
                <th class="num">Inicial</th>
                <th class="num">Gastado</th>
                <th>Inicio</th>
                <th>Fin</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($producciones as $produccion)
                <tr>
                    <td>{{ $produccion->ID_produccion }}</td>
                    <td>{{ $produccion->Titulo }}</td>
                    <td>{{ optional($produccion->cliente)->Nombre ?? 'Sin cliente' }}</td>
                    <td>{{ $produccion->Tipo }}</td>
                    <td>{{ $produccion->Estado }}</td>
                    <td>{{ $produccion->Etapa }}</td>
                    <td class="num">{{ number_format((float) $produccion->Presupuesto_inicial, 0, ',', '.') }}</td>
                    <td class="num">{{ number_format((float) $produccion->Presupuesto_gastado, 0, ',', '.') }}</td>
                    <td>{{ $produccion->Fecha_inicio }}</td>
                    <td>{{ $produccion->Fecha_fin }}</td>
                </tr>
            @empty
                <tr><td colspan="10">No hay producciones con esos filtros.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="pie">MEDIAPRO · Reporte generado automaticamente desde la API v1 · imagenescreativas.online</div>
</body>
</html>
