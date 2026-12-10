@extends('layouts.admin')

@section('titulo', 'Laboratorio')

@php
    $claseEstado = [
        'Pendiente' => 'media', 'Muestra tomada' => 'baja', 'En proceso' => 'alta',
        'Listo' => 'activo', 'Cancelado' => 'inactivo',
    ];
    $claseResultado = ['Cargado' => 'baja', 'Validado' => 'media', 'Publicado' => 'activo'];
    // Solo presentación
    $tarjetaEstado = ['Pendiente' => ['#CC783C', '#fbefe5', 'fa-clock'], 'Muestra tomada' => ['#6E9459', '#eef4e6', 'fa-vial'],
                      'En proceso' => ['#3F8A7A', '#e1f3f0', 'fa-flask'], 'Listo' => ['#4C7D5F', '#e6f1ea', 'fa-circle-check'], 'Cancelado' => ['#9AA5A0', '#eef1ef', 'fa-ban']];
    $tonos = [['#2F5A40','#E3EFE7'],['#8A4A1D','#FBEFE5'],['#1E6E64','#E1F3F0'],['#7A5A12','#FBF3E0'],['#4B6A2C','#EEF4E6'],['#7F3F1A','#F6E6DC']];
    $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
    $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
@endphp

@push('head')
<style>
    /* ===== Laboratorio · Órdenes de examen: presentación ===== */
    .lb-resumen { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; margin-bottom: 20px; }
    @media (max-width: 1300px) { .lb-resumen { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    .lb-resumen .estado-tarjeta .num { font-size: 26px; font-variant-numeric: tabular-nums; color: var(--titulo); }
    .lb-filtros { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; background: #fff; border: 1px solid var(--borde); border-radius: 16px; padding: 14px 16px; box-shadow: var(--sombra); margin-bottom: 20px; }
    .lb-filtros .campo-buscar { position: relative; flex: 1 1 340px; max-width: 520px; }
    .lb-filtros .campo-buscar i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--suave); font-size: 13px; pointer-events: none; }
    .lb-filtros input, .lb-filtros select { height: 42px; margin: 0; padding: 0 12px; border: 1.5px solid var(--borde-input); border-radius: 10px; font: inherit; font-size: 14px; background: #fff; }
    .lb-filtros .campo-buscar input { width: 100%; padding-left: 36px; }
    .lb-filtros input:focus, .lb-filtros select:focus { outline: none; border-color: var(--cies); box-shadow: 0 0 0 3px var(--foco); }
    .lb-tabla td { vertical-align: middle; }
    .lb-tabla thead th { background: #f3f7f4; color: var(--cies-prof); }
    .lb-tabla .lb-examen { font-weight: 600; color: var(--titulo); }
    .lb-tabla .badge { white-space: nowrap; }
    .lb-tabla .badge.media { background: #fbefe5; color: #8a4a1d; border: 1px solid #f1d3bd; }
    .lb-tabla .badge.baja { background: #eef4e6; color: #4b6a2c; border: 1px solid #d5e3c6; }
    .lb-tabla .badge.alta { background: #e1f3f0; color: #1e6e64; border: 1px solid #bfe1da; }
    .lb-tabla .badge.activo { background: #e6f1ea; color: #2f5a40; border: 1px solid #c9dfd0; }
    .lb-tabla .badge.inactivo, .lb-tabla .badge:not([class*=" "]) { background: #eef1ef; color: #5f6b65; border: 1px solid #dde3df; }
    .lb-tabla .badge.critica { background: #f6e6dc; color: #7f3f1a; border: 1px solid #e8c8b3; }
    .lb-tabla .lb-res .badge.media { background: #e1f3f0; color: #1e6e64; border-color: #bfe1da; }
    .lb-tabla tbody tr.lb-urgente td:first-child { box-shadow: inset 3px 0 0 #CC783C; }
    .lb-tabla td.lb-acc form { margin: 0; }
    .lb-tabla td.lb-acc .btn { margin: 2px 4px 2px 0; }
    .lb-tabla .persona::before { display: none; }
    .lb-tabla .persona .datos div { white-space: nowrap; }
    .lb-tabla td:nth-child(2) { min-width: 150px; }
    .lb-tabla td:nth-child(3) { min-width: 190px; }
    .lb-tabla td.lb-res { min-width: 210px; }
</style>
@endpush

@section('contenido')
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-flask"></i></div>
        <div class="enc-txt">
    <h1>Órdenes de examen</h1>
    <p class="sub">Toma de muestra, carga, validación y publicación de resultados.</p>
        </div>
    </div>
    @php
        $panel = app(\App\Services\IndicadoresRolService::class)->laboratorio();
        // Solo presentación: colores de los gráficos con la paleta de la clínica (los datos no cambian).
        $coloresDona = ['Pendiente' => '#CC783C', 'Muestra tomada' => '#86A873', 'En proceso' => '#3F8A7A', 'Listo' => '#4C7D5F', 'Cancelado' => '#C9D1CC'];
        foreach ($panel['graficos'] as $g => $gr) {
            if ($gr['id'] === 'lb-est' && !empty($gr['etiquetas'])) {
                $panel['graficos'][$g]['op']['colores'] = array_map(fn ($e) => $coloresDona[$e] ?? '#9AA5A0', $gr['etiquetas']);
            } elseif ($gr['id'] === 'lb-ex' && !empty($gr['series'])) {
                $vals = array_values($gr['series'])[0];
                $maxV = $vals ? max($vals) : 0;
                $panel['graficos'][$g]['op']['colores'] = array_map(fn ($v) => $maxV > 0 && $v == $maxV ? '#2F5A40' : '#7FA58C', $vals);
            }
        }
    @endphp
    <h2 class="seccion"><i class="fas fa-chart-column"></i> Indicadores</h2>
    @include('partials.panel-graficos', ['panel' => $panel])

    <div class="lb-resumen">
        @foreach ($estados as $e)
            @php $te = $tarjetaEstado[$e] ?? ['#4C7D5F', '#e6f1ea', 'fa-flask']; @endphp
            <div class="estado-tarjeta" style="--c: {{ $te[0] }}; --cb: {{ $te[1] }};">
                <div class="ico"><i class="fas {{ $te[2] }}"></i></div>
                <div>
                <div class="num">{{ $contadores[$e] }}</div>
                <div class="lbl">{{ $e }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <form method="GET" action="{{ route('laboratorio.dashboard') }}" class="lb-filtros">
        <div class="campo-buscar"><i class="fas fa-magnifying-glass"></i><input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar por orden, paciente, CI o examen"></div>
        <select name="estado">
            <option value="">Todos los estados</option>
            @foreach ($estados as $e)
                <option value="{{ $e }}" @selected($estado === $e)>{{ $e }}</option>
            @endforeach
        </select>
        <select name="prioridad">
            <option value="">Cualquier prioridad</option>
            <option value="Urgente" @selected($prioridad === 'Urgente')>Urgente</option>
            <option value="Normal" @selected($prioridad === 'Normal')>Normal</option>
        </select>
        <button type="submit" class="btn"><i class="fas fa-filter"></i> Filtrar</button>
        @if ($buscar !== '' || $estado !== '' || $prioridad !== '')
            <a href="{{ route('laboratorio.dashboard') }}" class="btn"><i class="fas fa-xmark"></i> Limpiar</a>
        @endif
    </form>

    <div class="card tarjeta-seccion" style="overflow-x: auto;">
        <div class="ts-cab"><h2><i class="fas fa-vials"></i> Órdenes de examen</h2></div>
        <div class="ts-cuerpo">
        <table class="lb-tabla">
            <thead>
                <tr>
                    <th>Orden</th>
                    <th>Paciente</th>
                    <th>Examen</th>
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th>Resultado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ordenes as $o)
                    <tr @class(['lb-urgente' => $o->PRI_ORD === 'Urgente' && !in_array($o->EST_ORD, ['Listo', 'Cancelado'], true)])>
                        <td>
                            <span class="codigo">{{ $o->COD_ORD }}</span>
                            <div style="color: var(--suave); font-size: 12px;">{{ $o->FEC_ORD }}</div>
                        </td>
                        <td>
                            <div class="persona" data-ini="{{ $iniciales($o->NOM_PAC . ' ' . $o->APE_PAC) }}" style="{{ $estilo($o->CI_PAC) }}"><div class="datos">
                            <strong>{{ $o->NOM_PAC }} {{ $o->APE_PAC }}</strong>
                            <div style="color: var(--suave); font-size: 12px;">CI {{ $o->CI_PAC }}</div>
                            </div></div>
                        </td>
                        <td>
                            <span class="lb-examen">{{ $o->NOM_SRV }}</span>
                            @if ($o->IND_ORD)
                                <div style="color: var(--suave); font-size: 12px;">{{ $o->IND_ORD }}</div>
                            @endif
                        </td>
                        <td>
                            @if ($o->PRI_ORD === 'Urgente')
                                <span class="badge critica"><i class="fas fa-bolt"></i> Urgente</span>
                            @else
                                <span class="badge">Normal</span>
                            @endif
                        </td>
                        <td><span class="badge {{ $claseEstado[$o->EST_ORD] ?? '' }}">{{ $o->EST_ORD }}</span></td>
                        <td class="lb-res">
                            @if ($o->COD_RES)
                                <span class="badge {{ $claseResultado[$o->EST_RES] ?? '' }}">{{ $o->EST_RES }}</span>
                                @if ($o->CRI_RES)
                                    <span class="badge critica"><i class="fas fa-triangle-exclamation"></i> Crítico</span>
                                @endif
                                <div style="color: var(--suave); font-size: 12px; margin-top: 4px;">{{ \Illuminate\Support\Str::limit($o->DES_RES, 90) }}</div>
                                    @if ($o->ARC_RES)
                                        <a href="{{ route('resultados.archivo', $o->COD_RES) }}" target="_blank" class="btn sm" style="margin-top: 4px;"><i class="fas fa-paperclip"></i> Adjunto</a>
                                    @endif
                            @else
                                —
                            @endif
                        </td>
                        <td class="lb-acc" style="white-space: nowrap;">
                            @if ($o->EST_ORD === 'Pendiente')
                                <form method="POST" action="{{ route('laboratorio.avanzar', $o->COD_ORD) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn principal"><i class="fas fa-vial"></i> Tomar muestra</button>
                                </form>
                                <form method="POST" action="{{ route('laboratorio.cancelar', $o->COD_ORD) }}" style="display: inline;"
                                      onsubmit="return confirm('¿Cancelar la orden {{ $o->COD_ORD }}?');">
                                    @csrf
                                    <button type="submit" class="btn peligro"><i class="fas fa-xmark"></i> Cancelar</button>
                                </form>
                            @elseif ($o->EST_ORD === 'Muestra tomada')
                                <form method="POST" action="{{ route('laboratorio.avanzar', $o->COD_ORD) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn principal"><i class="fas fa-play"></i> Iniciar proceso</button>
                                </form>
                            @elseif ($o->EST_ORD === 'En proceso')
                                @if (!$o->COD_RES)
                                    <a href="{{ route('laboratorio.resultado', $o->COD_ORD) }}" class="btn principal"><i class="fas fa-file-arrow-up"></i> Cargar resultado</a>
                                @elseif ($o->EST_RES === 'Cargado')
                                    <form method="POST" action="{{ route('laboratorio.validar', $o->COD_ORD) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn principal"><i class="fas fa-check-double"></i> Validar</button>
                                    </form>
                                @elseif ($o->EST_RES === 'Validado')
                                    <form method="POST" action="{{ route('laboratorio.publicar', $o->COD_ORD) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn principal"><i class="fas fa-paper-plane"></i> Publicar</button>
                                    </form>
                                @endif
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="ts-vacio"><i class="fas fa-vials"></i>No hay órdenes con esos filtros.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
@endsection