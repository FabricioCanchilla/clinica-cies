<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #0f172a; }
    .cab { border-bottom: 3px solid #cc783c; padding-bottom: 8px; margin-bottom: 12px; }
    h1 { color: #3b6449; font-size: 16px; margin: 0 0 4px; }
    .meta { color: #475569; font-size: 9px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background: #3b6449; color: #fff; text-align: left; padding: 6px; font-size: 9px; }
    td { border: 1px solid #cbd5e1; padding: 5px; vertical-align: top; }
    tr:nth-child(even) td { background: #f1f5f9; }
    .pie { margin-top: 14px; font-size: 8px; color: #64748b; }
</style>
</head>
<body>
    <div class="cab">
        <h1>Clínica CIES — {{ $titulo }}</h1>
        <div class="meta">
            @foreach ($meta as $linea){{ $linea }}<br>@endforeach
            @if ($filtros['desde'] || $filtros['hasta'])
                Periodo: {{ $filtros['desde'] ? \Carbon\Carbon::parse($filtros['desde'])->format('d/m/Y') : 'inicio' }}
                al {{ $filtros['hasta'] ? \Carbon\Carbon::parse($filtros['hasta'])->format('d/m/Y') : 'hoy' }}<br>
            @endif
            @if ($filtros['q']) Búsqueda: "{{ $filtros['q'] }}"<br> @endif
            Generado por {{ $generadoPor }} el {{ $generadoEn }}
        </div>
    </div>

    @if (empty($filas))
        <p>No hay registros para los filtros elegidos.</p>
    @else
        <table>
            <thead><tr>@foreach ($columnas as $c)<th>{{ $c }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach ($filas as $fila)
                    <tr>@foreach ($fila as $celda)<td>{{ $celda }}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
        <div class="pie">{{ count($filas) }} registro(s). Listado informativo generado por {{ $generadoPor }}; no es un comprobante ni un documento oficial de la clínica.</div>
    @endif
</body>
</html>
