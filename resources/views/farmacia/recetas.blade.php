@extends('layouts.admin')

@section('titulo', 'Farmacia')

@php
    $claseEstado = ['Activa' => 'media', 'Completada' => 'activo', 'Anulada' => 'inactivo'];
    // Solo presentación
    $tarjetaEstado = ['Activa' => ['#CC783C', '#fbefe5', 'fa-hourglass-half'], 'Completada' => ['#4C7D5F', '#e6f1ea', 'fa-circle-check'], 'Anulada' => ['#9AA5A0', '#eef1ef', 'fa-ban']]; // los números van en color de título
    $tonos = [['#2F5A40','#E3EFE7'],['#8A4A1D','#FBEFE5'],['#1E6E64','#E1F3F0'],['#7A5A12','#FBF3E0'],['#4B6A2C','#EEF4E6'],['#7F3F1A','#F6E6DC']];
    $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
    $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
@endphp

@push('head')
<style>
    /* ===== Farmacia · Recetas: presentación ===== */
    .fm-filtros { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; background: #fff; border: 1px solid var(--borde); border-radius: 16px; padding: 14px 16px; box-shadow: var(--sombra); margin-bottom: 20px; }
    .fm-filtros .campo-buscar { position: relative; flex: 1 1 340px; max-width: 520px; }
    .fm-filtros .campo-buscar i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--suave); font-size: 13px; pointer-events: none; }
    .fm-filtros input, .fm-filtros select { height: 42px; margin: 0; padding: 0 12px; border: 1.5px solid var(--borde-input); border-radius: 10px; font: inherit; font-size: 14px; background: #fff; }
    .fm-filtros .campo-buscar input { width: 100%; padding-left: 36px; }
    .fm-filtros input:focus, .fm-filtros select:focus { outline: none; border-color: var(--cies); box-shadow: 0 0 0 3px var(--foco); }
    .fm-tabla td { vertical-align: middle; }
    .fm-tabla .badge.media { background: #fbefe5; color: #8a4a1d; border: 1px solid #f1d3bd; }
    .fm-tabla .badge.activo { background: #e6f1ea; color: #2f5a40; border: 1px solid #c9dfd0; }
    .fm-tabla .badge.critica { background: #f6e6dc; color: #7f3f1a; border: 1px solid #e8c8b3; }
    .fm-tabla .badge.inactivo { background: #eef1ef; color: #5f6b65; border: 1px solid #dde3df; }
    .fm-tabla .badge.bloqueado { background: #eef1ef; color: #5f6b65; border: 1px solid #dde3df; }
    .fm-tabla thead th { background: #f3f7f4; color: var(--cies-prof); }
    .fm-resumen .estado-tarjeta .num { color: var(--titulo) !important; }
    .fm-num { font-variant-numeric: tabular-nums; font-weight: 600; color: var(--titulo); }
    .fm-resumen { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 20px; }
    .fm-resumen .estado-tarjeta .num { font-size: 28px; font-variant-numeric: tabular-nums; }
    .fm-alerta { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; background: #fdf7f2 !important; border: 1px solid #f1dccb !important; border-left: 4px solid #CC783C !important; color: #6b3d1c !important; border-radius: 12px; padding: 14px 18px; }
    .fm-alerta > i { width: 32px; height: 32px; border-radius: 9px; display: grid; place-items: center; background: #fbe9dc; color: #b9662b; flex-shrink: 0; }
    .fm-alerta a { margin-left: auto; padding: 6px 14px; border-radius: 9px; background: #fff; border: 1px solid #ecd3c0; text-decoration: none; }
    .fm-alerta a:hover { background: #fdf3ea; }
    .fm-entregado { display: flex; flex-direction: column; gap: 6px; min-width: 110px; }
    .fm-entregado .fm-bar { height: 6px; max-width: 120px; border-radius: 99px; background: #eef2ef; overflow: hidden; }
    .fm-entregado .fm-bar span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #86a873, var(--cies-dark)); }
    .fm-entregado.parcial .fm-bar span { background: #9CC3A9; }
</style>
@endpush

@section('contenido')
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-prescription-bottle-medical"></i></div>
        <div class="enc-txt">
    <h1>Recetas</h1>
    <p class="sub">Despacho de recetas electrónicas con descuento de stock por lote (PEPS).</p>
        </div>
    </div>
    @php
        $panel = app(\App\Services\IndicadoresRolService::class)->farmacia();
        // Solo presentación: colores de los gráficos con la paleta de la clínica (los datos no cambian).
        $tonoVerde = function ($v, $max) {
            $t = $max > 0 ? $v / $max : 0; $a = [168, 197, 178]; $b = [47, 90, 64];
            return sprintf('#%02x%02x%02x', ...array_map(fn ($x, $y) => (int) round($x + ($y - $x) * $t), $a, $b));
        };
        $coloresDona = ['Vigente' => '#4C7D5F', 'Por vencer' => '#CC783C', 'Vencido' => '#A65A2C', 'Agotado' => '#C9D1CC',
                        'Activa' => '#CC783C', 'Completada' => '#4C7D5F', 'Anulada' => '#9AA5A0'];
        foreach ($panel['graficos'] as $g => $gr) {
            if (in_array($gr['id'], ['fm-lotes', 'fm-rec'], true) && !empty($gr['etiquetas'])) {
                $panel['graficos'][$g]['op']['colores'] = array_map(fn ($e) => $coloresDona[$e] ?? '#9AA5A0', $gr['etiquetas']);
            } elseif (in_array($gr['id'], ['fm-stock', 'fm-ventas'], true) && !empty($gr['series'])) {
                $vals = array_values($gr['series'])[0];
                $maxV = $vals ? max($vals) : 0;
                $panel['graficos'][$g]['op']['colores'] = array_map(fn ($v) => $gr['id'] === 'fm-stock'
                    ? ($v < 30 ? '#CC783C' : '#7FA58C')
                    : ($maxV > 0 && $v == $maxV ? '#2F5A40' : '#7FA58C'), $vals);
            }
        }
    @endphp
    <h2 class="seccion"><i class="fas fa-chart-column"></i> Indicadores</h2>
    @include('partials.panel-graficos', ['panel' => $panel])

    @if ($alertas['vencidos'] > 0 || $alertas['por_vencer'] > 0)
        <div class="alerta fm-alerta">
            <i class="fas fa-triangle-exclamation"></i>
            <span>Alerta de vencimiento:
            @if ($alertas['vencidos'] > 0) <strong>{{ $alertas['vencidos'] }}</strong> lote(s) vencido(s) con stock. @endif
            @if ($alertas['por_vencer'] > 0) <strong>{{ $alertas['por_vencer'] }}</strong> lote(s) por vencer. @endif
            </span>
            <a href="{{ route('farmacia.lotes') }}" style="color:inherit; font-weight:700;">Ver lotes</a>
        </div>
    @endif

    <div class="fm-resumen">
        @foreach ($estados as $e)
            @php $te = $tarjetaEstado[$e] ?? ['#4C7D5F', '#e6f1ea', 'fa-file-prescription']; @endphp
            <div class="estado-tarjeta" style="--c: {{ $te[0] }}; --cb: {{ $te[1] }};">
                <div class="ico"><i class="fas {{ $te[2] }}"></i></div>
                <div>
                <div class="num" style="color: {{ $te[0] }};">{{ $contadores[$e] }}</div>
                <div class="lbl">{{ $e }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <form method="GET" action="{{ route('farmacia.dashboard') }}" class="fm-filtros">
        <div class="campo-buscar"><i class="fas fa-magnifying-glass"></i><input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar por receta, paciente o CI"></div>
        <select name="estado">
            <option value="">Todos los estados</option>
            @foreach ($estados as $e)
                <option value="{{ $e }}" @selected($estado === $e)>{{ $e }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn"><i class="fas fa-filter"></i> Filtrar</button>
        @if ($buscar !== '' || $estado !== '')
            <a href="{{ route('farmacia.dashboard') }}" class="btn"><i class="fas fa-xmark"></i> Limpiar</a>
        @endif
    </form>

    <div class="card tarjeta-seccion" style="overflow-x: auto;">
        <div class="ts-cab"><h2><i class="fas fa-file-prescription"></i> Recetas</h2></div>
        <div class="ts-cuerpo">
        <table class="fm-tabla">
            <thead>
                <tr>
                    <th>Receta</th>
                    <th>Paciente</th>
                    <th>Médico</th>
                    <th>Estado</th>
                    <th>Entregado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recetas as $r)
                    <tr>
                        <td>
                            <span class="codigo">{{ $r->COD_REC }}</span>
                            <div style="color: var(--suave); font-size: 12px;">{{ $r->FEC_REC }}</div>
                        </td>
                        <td>
                            <div class="persona" data-ini="{{ $iniciales($r->NOM_PAC . ' ' . $r->APE_PAC) }}" style="{{ $estilo($r->CI_PAC) }}"><div class="datos">
                            <strong>{{ $r->NOM_PAC }} {{ $r->APE_PAC }}</strong>
                            <div style="color: var(--suave); font-size: 12px;">CI {{ $r->CI_PAC }}</div>
                            </div></div>
                        </td>
                        <td><span class="con-icono"><i class="fas fa-user-doctor" style="color: var(--tenue);"></i> {{ $r->NOM_EMP }} {{ $r->APE_EMP }}</span></td>
                        <td><span class="badge {{ $claseEstado[$r->EST_REC] ?? '' }}">{{ $r->EST_REC }}</span></td>
                        <td>
                            @php $pct = (int) $r->requeridas > 0 ? min(100, round((int) $r->entregadas * 100 / (int) $r->requeridas)) : 0; @endphp
                            <div class="fm-entregado {{ $pct < 100 ? 'parcial' : '' }}"><span class="fm-num">{{ (int) $r->entregadas }} / {{ (int) $r->requeridas }} uds</span><div class="fm-bar"><span style="width: {{ $pct }}%;"></span></div></div>
                        </td>
                        <td>
                            <a href="{{ route('farmacia.receta', $r->COD_REC) }}"
                               class="btn {{ $r->EST_REC === 'Activa' ? 'principal' : '' }}">
                                <i class="fas {{ $r->EST_REC === 'Activa' ? 'fa-prescription-bottle-medical' : 'fa-eye' }}"></i> {{ $r->EST_REC === 'Activa' ? 'Despachar' : 'Ver' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="ts-vacio"><i class="fas fa-file-prescription"></i>No hay recetas con esos filtros.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
@endsection