@extends('layouts.admin')

@section('titulo', 'Auditoría')

@push('head')
<style>
    /* ===== Auditoría: presentación ===== */
    .au-panel .kpis { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    @media (max-width: 1100px) { .au-panel .kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .au-errores { border-left: 4px solid #c0504d; background: #fdf3f2; color: #8a2a27; font-size: 14px; display: grid; gap: 4px; }
    .au-filtros { display: block; background: #fff; border: 1px solid var(--borde); border-radius: 16px; padding: 18px 20px; box-shadow: var(--sombra); margin-bottom: 20px; }
    .au-fila { display: grid; gap: 12px 14px; margin-bottom: 14px; }
    .au-fila.f1 { grid-template-columns: 1.6fr 1fr 1.2fr; }
    .au-fila.f2 { grid-template-columns: repeat(4, minmax(0, 1fr)) repeat(2, minmax(150px, .9fr)); }
    .au-filtros .campo { display: flex; flex-direction: column; gap: 5px; margin: 0; min-width: 0; }
    .au-filtros .campo > span:first-child { font-size: 11px; font-weight: 700; color: var(--naranja-dark); text-transform: uppercase; letter-spacing: .05em; }
    .au-filtros input, .au-filtros select { width: 100%; margin: 0; min-width: 0; }
    .au-filtros input, .au-filtros select { padding: 10px 12px; border: 1.5px solid var(--borde-input); border-radius: 10px; font-size: 14px; font-family: inherit; background: #fff; color: var(--texto); color-scheme: light; height: 42px; }
    .au-filtros input:focus, .au-filtros select:focus { outline: none; border-color: var(--cies); box-shadow: 0 0 0 3px var(--foco); }
    .au-buscar { position: relative; display: block; }
    .au-buscar i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--suave); font-size: 13px; pointer-events: none; }
    .au-buscar input { padding-left: 36px; }
    .au-acciones { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; padding-top: 14px; border-top: 1px dashed var(--borde); }
    .au-acciones .au-sep { flex: 1; }
    .au-acciones .btn i { margin-right: 2px; }
    .au-acciones .btn.au-excel { color: #1f6b3e; border-color: #b9dcc6; background: #f1f9f4; }
    .au-acciones .btn.au-excel:hover { background: #e2f2e8; }
    .au-acciones .btn.au-pdf { color: #a63a2f; border-color: #efc6bf; background: #fdf4f2; }
    .au-acciones .btn.au-pdf:hover { background: #fbe6e2; }
    .au-tabla td { vertical-align: middle; font-size: 13.5px; }
    .au-fecha { display: flex; flex-direction: column; white-space: nowrap; line-height: 1.3; }
    .au-fecha b { font-weight: 700; color: var(--titulo); }
    .au-fecha small { color: var(--suave); font-size: 12px; }
    .au-accion { font-weight: 700; color: var(--titulo); }
    .au-tabla td.au-detalle { min-width: 220px; max-width: 340px; color: var(--texto); line-height: 1.5; }
    .au-ip { font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', monospace; font-size: 12.5px; color: var(--suave); white-space: nowrap; }
    .au-tabla .badge { display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
    .au-tabla .badge::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; opacity: .8; }
    .au-tabla .badge.au-cri-baja { background: #e3f1e8; color: #25603d; border: 1px solid #c3dfcc; }
    .au-tabla .badge.au-cri-media { background: #fbf3e0; color: #7a5a12; border: 1px solid #efd9a6; }
    .au-tabla .badge.au-cri-alta { background: #fbeadc; color: #9a4d1c; border: 1px solid #f0cfb3; }
    .au-tabla .badge.au-cri-critica { background: #fde8e8; color: #b42323; border: 1px solid #f4c2c2; }
    .au-tabla tbody tr.au-grave td:first-child { box-shadow: inset 3px 0 0 #c0504d; }
    .au-tabla .con-icono { white-space: normal; align-items: center; min-width: 150px; }
    .au-tabla .con-icono i { flex-shrink: 0; }
    .au-tabla th, .au-tabla td { padding-left: 10px; padding-right: 10px; }
    .au-tabla .codigo { white-space: normal; line-height: 1.5; }
    .au-paciente small { display: block; color: var(--suave); font-size: 12px; }
    .au-vacio { padding: 34px 10px; display: flex; flex-direction: column; align-items: center; gap: 10px; color: var(--suave); text-align: center; }
    .au-vacio i { width: 46px; height: 46px; border-radius: 50%; display: grid; place-items: center; background: var(--naranja-bg); color: var(--naranja-dark); font-size: 18px; }
    .au-paginas { display: flex; justify-content: flex-end; gap: 10px; margin-top: 16px; }
    @media (max-width: 1200px) { .au-fila.f1, .au-fila.f2 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
</style>
@endpush

@section('contenido')
    <div class="encabezado-pagina naranja">
        <div class="enc-ico"><i class="fas fa-clipboard-list"></i></div>
        <div class="enc-txt">
            <h1>Auditoría</h1>
            <p class="sub">Registro de acciones del sistema. Solo lectura: no se puede editar ni eliminar.</p>
        </div>
    </div>
    @php
        $panel = app(\App\Services\IndicadoresRolService::class)->auditoria();
        // Solo presentación: colores de los gráficos con la paleta de la clínica (los datos no cambian).
        $coloresCri = ['Baja' => '#4C7D5F', 'Media' => '#E0A93B', 'Alta' => '#CC783C', 'Crítica' => '#B5514A'];
        foreach ($panel['graficos'] as $i => $gr) {
            if ($gr['id'] === 'au-crit' && !empty($gr['etiquetas'])) {
                $panel['graficos'][$i]['op']['colores'] = array_map(fn ($e) => $coloresCri[$e] ?? '#94A3B8', $gr['etiquetas']);
            } elseif ($gr['id'] === 'au-dom' && !empty($gr['etiquetas'])) {
                $panel['graficos'][$i]['op']['colores'] = array_map(function ($d) {
                    $d = mb_strtolower((string) $d);
                    return match (true) {
                        str_contains($d, 'usuario')   => '#86A873',
                        str_contains($d, 'seguridad') => '#2F5A40',
                        str_contains($d, 'clínic'), str_contains($d, 'clinic') => '#CC783C',
                        str_contains($d, 'financ')    => '#E0A93B',
                        default                       => '#7D8F86',
                    };
                }, $gr['etiquetas']);
            } elseif ($gr['id'] === 'au-acc' && !empty($gr['series']['Eventos'])) {
                $maxAcc = max(1, max($gr['series']['Eventos']));
                $panel['graficos'][$i]['op']['colores'] = array_map(function ($v) use ($maxAcc) {
                    $t = $v / $maxAcc; $a = [168, 197, 178]; $b = [47, 90, 64];
                    return sprintf('#%02x%02x%02x', ...array_map(fn ($x, $y) => (int) round($x + ($y - $x) * $t), $a, $b));
                }, $gr['series']['Eventos']);
            }
        }
        $tonos = [['#2F5A40','#E3EFE7'],['#8A4A1D','#FBEFE5'],['#1E6E64','#E1F3F0'],['#7A5A12','#FBF3E0'],['#34507A','#E6EDF7'],['#7A3956','#F6E7EE']];
        $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
        $icoDom = function ($d) {
            $d = mb_strtolower((string) $d);
            return match (true) {
                str_contains($d, 'usuario')    => 'fa-users',
                str_contains($d, 'seguridad')  => 'fa-shield-halved',
                str_contains($d, 'clínic'), str_contains($d, 'clinic') => 'fa-stethoscope',
                str_contains($d, 'financ')     => 'fa-coins',
                default                        => 'fa-folder-open',
            };
        };
    @endphp
    <h2 class="seccion"><i class="fas fa-chart-column"></i> Resumen de los últimos 30 días</h2>
    <div class="au-panel">
        @include('partials.panel-graficos', ['panel' => $panel])
    </div>

    @if ($errors->any())
        <div class="card au-errores" style="margin-bottom: 12px;">
            @foreach ($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    <h2 class="seccion naranja"><i class="fas fa-list-ul"></i> Registro de eventos</h2>
    <form method="GET" action="{{ route('admin.auditoria') }}" class="au-filtros">
        <div class="au-fila f1">
        <label class="campo"><span>Buscar</span>
            <span class="au-buscar"><i class="fas fa-magnifying-glass"></i><input type="text" name="buscar" value="{{ $f['buscar'] }}" placeholder="Detalle, registro o código"></span></label>
        <label class="campo"><span>Usuario</span><input type="text" name="usuario" value="{{ $f['usuario'] }}" placeholder="Usuario"></label>
        <label class="campo"><span>Paciente</span><input type="text" name="paciente" value="{{ $f['paciente'] }}" placeholder="Paciente / CI / expediente"></label>
        </div>

        <div class="au-fila f2">
        <label class="campo"><span>Rol</span>
        <select name="rol">
            <option value="">Todo rol</option>
            @foreach ($roles as $r)
                <option value="{{ $r->COD_ROL }}" @selected($f['rol'] === $r->COD_ROL)>{{ $r->DES_ROL }}</option>
            @endforeach
        </select></label>

        <label class="campo"><span>Acción</span>
        <select name="accion">
            <option value="">Toda acción</option>
            @foreach ($acciones as $a)
                <option value="{{ $a }}" @selected($f['accion'] === $a)>{{ $a }}</option>
            @endforeach
        </select></label>

        <label class="campo"><span>Criticidad</span>
        <select name="criticidad">
            <option value="">Toda criticidad</option>
            @foreach (['Baja', 'Media', 'Alta', 'Crítica'] as $c)
                <option value="{{ $c }}" @selected($f['criticidad'] === $c)>{{ $c }}</option>
            @endforeach
        </select></label>

        <label class="campo"><span>Dominio</span>
        <select name="dominio">
            <option value="">Todo dominio</option>
            @foreach ($dominios as $d)
                <option value="{{ $d->COD_DOM }}" @selected($f['dominio'] === $d->COD_DOM)>{{ $d->DES_DOM }}</option>
            @endforeach
        </select></label>

        <label class="campo"><span>Desde</span><input type="date" name="desde" value="{{ $f['desde'] }}" title="Desde"></label>
        <label class="campo"><span>Hasta</span><input type="date" name="hasta" value="{{ $f['hasta'] }}" title="Hasta"></label>
        </div>

        <div class="au-acciones">
        <button type="submit" class="btn principal"><i class="fas fa-filter"></i> Filtrar</button>
        @if (collect($f)->filter(fn ($v) => $v !== '')->isNotEmpty())
            <a href="{{ route('admin.auditoria') }}" class="btn"><i class="fas fa-xmark"></i> Limpiar</a>
        @endif
        <span class="au-sep"></span>

        <a href="{{ route('admin.auditoria.excel', request()->query()) }}" class="btn au-excel"><i class="fas fa-file-excel"></i> Exportar Excel</a>
        <a href="{{ route('admin.auditoria.pdf', request()->query()) }}" class="btn au-pdf"><i class="fas fa-file-pdf"></i> Exportar PDF</a>
        </div>
    </form>

    <div class="card lista-card au-tabla" style="overflow-x: auto;">
        <table data-sin-herramientas>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Acción</th>
                    <th>Criticidad</th>
                    <th>Dominio</th>
                    <th>Paciente</th>
                    <th>Registro</th>
                    <th>Detalle</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($registros as $r)
                    @php
                        $claseCri = match ($r->CRI_AUD) {
                            'Alta', 'Crítica' => 'bloqueado',
                            'Media'           => 'media',
                            default           => 'activo',
                        };
                    @endphp
                    <tr @class(['au-grave' => $claseCri === 'bloqueado'])>
                        <td><span class="au-fecha"><b>{{ \Carbon\Carbon::parse($r->FEC_AUD)->format('d/m/Y') }}</b><small>{{ \Carbon\Carbon::parse($r->FEC_AUD)->format('H:i:s') }}</small></span></td>
                        <td><span class="usuario-chip">{{ $r->USR_USR }}</span></td>
                        <td><span class="etq" style="{{ $estilo($r->DES_ROL) }}">{{ $r->DES_ROL }}</span></td>
                        <td><span class="au-accion">{{ $r->ACC_AUD }}</span></td>
                        <td><span class="badge {{ $claseCri }} au-cri-{{ \Illuminate\Support\Str::slug((string) $r->CRI_AUD) }}">{{ $r->CRI_AUD }}</span></td>
                        <td><span class="con-icono {{ $claseCri === 'bloqueado' ? 'naranja' : '' }}"><i class="fas {{ $icoDom($r->DES_DOM) }}"></i>{{ $r->DES_DOM }}</span></td>
                        <td class="au-paciente">
                            @if ($r->COD_PAC)
                                {{ $r->NOM_PAC }} {{ $r->APE_PAC }} <small>(CI {{ $r->CI_PAC }})</small>
                            @else
                                <span style="color: var(--tenue);">—</span>
                            @endif
                        </td>
                        <td><span class="codigo">{{ $r->ENT_AUD }} · {{ $r->REG_AUD }}</span></td>
                        <td class="au-detalle">{{ $r->DET_AUD }}</td>
                        <td><span class="au-ip">{{ $r->IP_AUD }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="10"><div class="au-vacio"><i class="fas fa-magnifying-glass"></i>No hay registros con esos filtros.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="au-paginas">
        @if ($registros->previousPageUrl())
            <a href="{{ $registros->previousPageUrl() }}" class="btn"><i class="fas fa-chevron-left"></i> Anterior</a>
        @endif
        @if ($registros->nextPageUrl())
            <a href="{{ $registros->nextPageUrl() }}" class="btn">Siguiente <i class="fas fa-chevron-right"></i></a>
        @endif
    </div>
@endsection