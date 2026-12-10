@extends('layouts.admin')

@section('titulo', 'Planificación de camas')

@push('head')
<style>
    /* ===== Planificación de camas: presentación ===== */
    .pc-baja { background: #9DBFA8; } .pc-media { background: #E3BE67; } .pc-alta { background: #D27D64; }
    .pc-reco { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; margin-bottom: 26px; }
    .pc-reco .card { position: relative; overflow: hidden; border-top: 0; padding: 22px 22px 20px; }
    .pc-reco .card::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 4px; background: var(--cies); }
    .pc-reco .card.naranja::before { background: var(--naranja); }
    .pc-reco .pc-ico { position: absolute; top: 18px; right: 18px; width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; font-size: 17px; background: var(--cies-bg); color: var(--cies-dark); }
    .pc-reco .card.naranja .pc-ico { background: var(--naranja-bg); color: var(--naranja-dark); }
    .pc-reco .lbl { font-size: 13.5px; color: var(--suave); line-height: 1.5; padding-right: 48px; }
    .pc-reco .num { font-size: 32px; font-weight: 800; color: var(--cies-dark); letter-spacing: -.02em; margin: 6px 0 8px; line-height: 1.1; }
    .pc-reco .card.naranja .num { color: var(--naranja-dark); }
    .pc-reco .lbl + .num + .lbl { padding-right: 0; }
    .pc-reco .lbl strong { color: var(--titulo); }
    .pc-bloque { margin-bottom: 24px; scroll-margin-top: 90px; position: relative; overflow: hidden; }
    .pc-bloque > h2, .pc-bloque .card-cabecera h2 { display: flex; align-items: center; gap: 10px; }
    .pc-bloque > h2 i, .pc-bloque .card-cabecera h2 i { width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center; background: var(--cies-bg); color: var(--cies-dark); font-size: 15px; margin: 0; flex-shrink: 0; }
    .pc-dos > .pc-bloque:nth-child(even) > h2 i { background: var(--naranja-bg); color: var(--naranja-dark); }
    .pc-texto { font-size: 14px; color: var(--texto); line-height: 1.6; margin-bottom: 16px; }
    .pc-nota { font-size: 13px; color: var(--suave); line-height: 1.6; margin-top: 12px; padding: 10px 12px; background: #f7faf8; border-radius: 10px; border-left: 3px solid var(--cies-borde); }
    .card-cabecera .pc-nota { background: transparent; border: 0; padding: 0; }
    .pc-dos { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .pc-tabla td, .pc-tabla th { padding: 11px 12px; }
    .pc-tabla td.c, .pc-tabla th.c { text-align: center; }
    .pc-tabla tr.sugerida td { background: #eaf4ed !important; font-weight: 700; color: var(--cies-prof); }
    .pc-tabla tr.sugerida td:first-child { box-shadow: inset 4px 0 0 var(--naranja); }
    .pc-pila { display: flex; gap: 2px; height: 14px; border-radius: 99px; overflow: hidden; min-width: 160px; background: #eef2ef; }
    .pc-pila span { display: block; height: 100%; }
    .pc-leyenda { display: flex; gap: 18px; font-size: 12.5px; color: var(--suave); margin-top: 14px; flex-wrap: wrap; }
    .pc-leyenda i { display: inline-block; width: 12px; height: 12px; border-radius: 4px; margin-right: 6px; vertical-align: -2px; }

    .pc-historial { display: flex; align-items: flex-end; gap: 5px; height: 170px; padding: 8px 6px 0; border-bottom: 2px solid var(--borde);
                    position: relative; background: repeating-linear-gradient(to top, transparent 0, transparent 39.5px, #f1f4f2 39.5px, #f1f4f2 40.5px); border-radius: 10px 10px 0 0; }
    .pc-historial .col { flex: 1; display: flex; flex-direction: column; justify-content: flex-end; height: 100%; position: relative; z-index: 1; }
    .pc-historial .col div { border-radius: 6px 6px 2px 2px; min-height: 3px; transition: filter .15s, transform .15s; transform-origin: bottom; }
    .pc-historial .col:hover div { filter: brightness(.92) saturate(1.15); }
    .pc-historial .col.actual div { outline: 2px dashed var(--cies-prof); outline-offset: 2px; }
    .pc-historial .linea { position: absolute; left: 0; right: 0; border-top: 1.5px dashed #b6c3bb; height: 0; z-index: 2; pointer-events: none; }
    .pc-historial .linea::after { content: attr(data-et); position: absolute; left: 6px; top: -10px; font-size: 10.5px; font-weight: 700; color: var(--cies-dark); background: #fff; border: 1px solid var(--cies-borde); border-radius: 999px; padding: 1px 8px; line-height: 16px; }
    .pc-meses { display: flex; gap: 5px; padding: 6px 6px 0; }
    .pc-meses span { flex: 1; font-size: 10px; color: var(--suave); text-align: center; overflow: visible; white-space: nowrap; }
    .pc-meses strong { color: var(--cies-prof); }

    .pc-vista { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; }
    .pc-vista div { border: 1px solid var(--borde); border-radius: 12px; padding: 14px 16px; font-size: 13px; color: var(--suave); position: relative; background: #fff; }
    .pc-vista div::before { content: ""; position: absolute; left: 0; top: 12px; bottom: 12px; width: 3px; border-radius: 0 3px 3px 0; background: var(--cies-borde); }
    .pc-vista div:last-child { background: #eaf4ed; border-color: var(--cies-borde); }
    .pc-vista div:last-child::before { background: var(--naranja); }
    .pc-vista strong { display: block; font-size: 19px; color: var(--titulo); margin-top: 4px; }
    .pc-vista div:last-child strong { color: var(--cies-prof); }

    .pc-barras .fila { display: grid; grid-template-columns: 90px 1fr 60px; gap: 12px; align-items: center; margin-bottom: 10px; font-size: 13.5px; }
    .pc-barras .fondo { background: #eef2ef; border-radius: 99px; height: 14px; overflow: hidden; }
    .pc-barras .barra { height: 100%; background: #b4bfb9; border-radius: 99px; }
    .pc-barras .barra.top { background: linear-gradient(90deg, #6f9b80, var(--cies-dark)); }
    .pc-barras strong { text-align: right; color: var(--titulo); }

    details.pc-ajustes summary { cursor: pointer; font-weight: 700; color: var(--titulo); font-size: 16px; list-style: none; display: flex; align-items: center; gap: 10px; }
    details.pc-ajustes summary::-webkit-details-marker { display: none; }
    details.pc-ajustes summary i { width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center; background: var(--naranja-bg); color: var(--naranja-dark) !important; margin: 0 !important; }
    details.pc-ajustes summary::after { content: ""; width: 8px; height: 8px; margin: 0 6px 4px auto; border-right: 2px solid var(--suave); border-bottom: 2px solid var(--suave); transform: rotate(45deg); transition: transform .2s; }
    details.pc-ajustes[open] summary::after { transform: rotate(-135deg); margin-bottom: -4px; }
    details.pc-ajustes[open] summary { margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--borde); }
    .pc-param { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0 16px; }
    .pc-param label, .pc-matriz label { display: block; font-size: 12px; font-weight: 700; color: #3e4a44; margin-bottom: 5px; }
    .pc-param input, .pc-param select { width: 100%; padding: 10px 12px; margin-bottom: 16px; border: 1.5px solid var(--borde-input); border-radius: 10px; font-size: 14px; background: #fff; }
    .pc-param input:focus, .pc-param select:focus, .pc-matriz input:focus { outline: none; border-color: var(--cies); box-shadow: 0 0 0 4px var(--foco); }
    .pc-matriz input { width: 100%; padding: 8px 10px; border: 1.5px solid var(--borde-input); border-radius: 9px; font-size: 13.5px; text-align: right; background: #fff; }
    .pc-tres { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0 12px; }

    .pc-arbol { display: grid; grid-template-columns: 180px 1fr; align-items: center; padding: 6px 0; }
    .pc-raiz { border-radius: 14px; padding: 16px 14px; text-align: center; font-weight: 800; color: #fff; position: relative; margin-right: 24px; font-size: 14px;
               background: linear-gradient(135deg, #5b8f6e, var(--cies-dark)); box-shadow: 0 8px 18px -8px rgba(47,90,64,.55); }
    .pc-raiz::after { content: ''; position: absolute; left: 100%; top: 50%; width: 24px; border-top: 2px solid var(--cies-borde); }
    .pc-ramas { border-left: 2px solid var(--cies-borde); }
    .pc-rama { display: grid; grid-template-columns: 200px 1fr; align-items: center; position: relative; padding: 9px 0 9px 24px; }
    .pc-rama::before { content: ''; position: absolute; left: 0; top: 50%; width: 24px; border-top: 2px solid var(--cies-borde); }
    .pc-opcion { border: 1.5px solid var(--borde-input); border-radius: 12px; padding: 11px; text-align: center; font-weight: 800; background: #fff; color: var(--titulo); }
    .pc-opcion small { display: block; font-weight: 500; color: var(--suave); margin-top: 2px; }
    .pc-rama ul { list-style: none; margin: 0 0 0 18px; padding: 2px 0 2px 16px; border-left: 2px solid #e6ece8; }
    .pc-rama li { display: flex; justify-content: space-between; gap: 12px; font-size: 13.5px; padding: 4px 0; max-width: 440px; color: var(--texto); }
    .pc-rama li i { display: inline-block; width: 10px; height: 10px; border-radius: 3px; margin-right: 8px; }
    .pc-rama.elegida .pc-opcion { border: 2px solid var(--cies); background: #eaf4ed; color: var(--cies-prof); box-shadow: 0 6px 16px -10px rgba(47,90,64,.6); position: relative; }
    .pc-rama.elegida::before { border-color: var(--cies); border-top-width: 3px; }
    .pc-rama.elegida ul { border-left-color: var(--cies-borde); }
    #decision .formulario label { display: block; font-size: 12.5px; font-weight: 700; color: #3e4a44; margin: 0 0 6px; }
    #decision .formulario select, #decision .formulario input[type=text] { display: block; width: 100%; padding: 11px 12px; margin-bottom: 16px; border: 1.5px solid var(--borde-input); border-radius: 10px; font-size: 14px; background: #fff; font-family: inherit; }
    #decision .formulario select:focus, #decision .formulario input:focus { outline: none; border-color: var(--cies); box-shadow: 0 0 0 4px var(--foco); }
    #decision .formulario { background: #f7faf8; border: 1px solid var(--borde); border-radius: 14px; padding: 20px; box-shadow: none; }
    #decision .formulario .ayuda { font-size: 12.5px; color: var(--suave); display: flex; align-items: center; gap: 6px; }
    #decision .tabla { align-self: start; border: 1px solid var(--borde); border-radius: 14px; overflow: hidden; }
    #decision .vacio { padding: 34px 10px; display: flex; flex-direction: column; align-items: center; gap: 10px; color: var(--suave); }
    #decision .vacio i { width: 46px; height: 46px; border-radius: 50%; display: grid; place-items: center; background: var(--cies-bg); color: var(--cies); font-size: 18px; }
    @media (max-width: 900px) { .pc-dos, .pc-tres, .pc-arbol, .pc-rama { grid-template-columns: 1fr; } }
</style>
@endpush

@section('contenido')
@php
    $bs = fn ($x) => 'Bs. ' . number_format((float) $x, 0, '.', ',');
    $pct = fn ($x) => number_format(100 * (float) $x, 0) . ' %';
    $caps = $param['capacidades'];
    $camas = fn ($k) => $caps[$k] . ' camas';
    $nivel = ['Baja', 'Media', 'Alta'];
    $claseNivel = ['pc-baja', 'pc-media', 'pc-alta'];
    $largo = $r['ve']['π (largo plazo)'];
    $sug = $r['recLargo'];
    $viables = $r['viables'];
    $matriz = $r['P'];
    $corto = $r['recCorto'];
    $actual = $caps[0];
    $mesesPico = $r['e0'] === 2 ? $r['retorno'][2] : $r['primerPaso'][$r['e0']][2];
    $orden = $r['desviacion'];
    asort($orden);
    $rango = array_flip(array_keys($orden));
    $estabilidad = fn ($k) => ['Más estable', 'Intermedia', 'Más variable'][$rango[$k]] ?? '—';
    $lista = fn ($ks) => implode(' o ', array_map(fn ($k) => $caps[$k], $ks)) . ' camas';
    $ganaAnual = $r['simulacion']['gana'];
    $mesesHist = $r['historial']['meses'];
    $verHist = array_slice($mesesHist, -36);
@endphp

<div class="encabezado-pagina">
    <div class="enc-ico"><i class="fas fa-chart-line"></i></div>
    <div class="enc-txt">
        <h1>Planificación de camas</h1>
        <p class="sub">Sugerencia de cuántas camas mantener habilitadas en internación, según la ocupación registrada mes a mes.</p>
    </div>
</div>

@foreach ($r['avisos'] as $aviso)
    <div class="alerta info"><i class="fas fa-circle-info"></i> {{ $aviso }}</div>
@endforeach

{{-- Resumen --}}
<div class="pc-reco">
    <div class="card">
        <i class="fas fa-bed pc-ico"></i>
        <div class="lbl">Capacidad sugerida</div>
        <div class="num">{{ $camas($sug) }}</div>
        <div class="lbl">
            @if ($caps[$sug] > $actual) <strong>{{ $caps[$sug] - $actual }} más</strong> que las {{ $actual }} actuales.
            @elseif ($caps[$sug] < $actual) <strong>{{ $actual - $caps[$sug] }} menos</strong> que las {{ $actual }} actuales.
            @else Mantener la capacidad actual. @endif
            Es la opción con mejor resultado esperado a largo plazo.
        </div>
    </div>
    <div class="card naranja">
        <i class="fas fa-calendar-week pc-ico"></i>
        <div class="lbl">Para los próximos {{ $r['n'] }} {{ $r['n'] === 1 ? 'mes' : 'meses' }}</div>
        <div class="num" style="color: var(--naranja);">{{ $camas($corto) }}</div>
        <div class="lbl">
            @if ($corto !== $sug)
                Con la demanda actual conviene habilitar <strong>temporalmente</strong> {{ $camas($corto) }} y volver a {{ $caps[$sug] }} cuando baje.
            @else
                Coincide con la capacidad sugerida.
            @endif
        </div>
    </div>
    <div class="card">
        <i class="fas fa-gauge-high pc-ico"></i>
        <div class="lbl">Ocupación de {{ $r['mesActual'] }}</div>
        <div class="num">{{ $r['historial']['actual'] ? number_format($r['historial']['actual']['ocupacion'], 0) . ' %' : '—' }}</div>
        <div class="lbl">Demanda <strong>{{ strtolower($nivel[$r['e0']]) }}</strong>{{ $param['inicio'] !== 'auto' ? ' (indicada en los ajustes)' : '' }}</div>
    </div>
    <div class="card naranja">
        <i class="fas fa-arrow-trend-up pc-ico"></i>
        <div class="lbl">Próximo mes de demanda alta</div>
        <div class="num">≈ {{ max(1, (int) round($mesesPico)) }} {{ round($mesesPico) == 1 ? 'mes' : 'meses' }}</div>
        <div class="lbl">{{ $r['e0'] === 2 ? 'La demanda ya es alta; suele repetirse con esa frecuencia.' : 'Tiempo esperado para preparar personal e insumos.' }}</div>
    </div>
</div>

{{-- Historial --}}
<div class="card pc-bloque">
    <div class="card-cabecera"><h2><i class="fas fa-chart-column"></i>Ocupación registrada</h2>
        <span class="pc-nota" style="margin: 0;">Últimos {{ count($verHist) }} meses · {{ $param['capRef'] }} camas de referencia</span></div>
    @if (empty($mesesHist))
        <div class="vacio"><i class="fas fa-bed"></i>Todavía no hay internaciones registradas. La sugerencia usa valores de referencia.</div>
    @else
        <div class="pc-historial">
            <div class="linea" data-et="alta" style="bottom: {{ $param['u2'] * 1.62 }}px;"></div>
            <div class="linea" data-et="baja" style="bottom: {{ $param['u1'] * 1.62 }}px;"></div>
            @foreach ($verHist as $m)
                <div class="col" title="{{ ucfirst($m['mes']) }}: {{ number_format($m['ocupacion'], 1) }} %">
                    <div class="{{ $claseNivel[$m['estado']] }}" style="height: {{ min(100, $m['ocupacion']) }}%;"></div></div>
            @endforeach
            @if ($r['historial']['actual'])
                @php $m = $r['historial']['actual']; @endphp
                <div class="col actual" title="{{ ucfirst($m['mes']) }} (en curso): {{ number_format($m['ocupacion'], 1) }} %">
                    <div class="{{ $claseNivel[$m['estado']] }}" style="height: {{ min(100, $m['ocupacion']) }}%;"></div></div>
            @endif
        </div>
        <div class="pc-meses">
            @foreach ($verHist as $i => $m)<span>{{ ($i % 3 === 0 || $i === count($verHist) - 1) ? rtrim(explode(' ', $m['mes'])[0], '.') . ' ' . substr($m['clave'], 2, 2) : '' }}</span>@endforeach
            @if ($r['historial']['actual'])<span><strong>hoy</strong></span>@endif
        </div>
        <div class="pc-leyenda">
            <span><i class="pc-baja"></i>Demanda baja (menos de {{ $param['u1'] + 0 }} %)</span>
            <span><i class="pc-media"></i>Demanda media</span>
            <span><i class="pc-alta"></i>Demanda alta (más de {{ $param['u2'] + 0 }} %)</span>
        </div>
    @endif
</div>

<div class="pc-dos">
    {{-- Qué esperar --}}
    <div class="card pc-bloque">
        <h2><i class="fas fa-calendar-days"></i>¿Qué esperar en los próximos meses?</h2>
        <p class="pc-texto">Probabilidad de cada nivel de demanda según cómo ha ido cambiando la ocupación de un mes al siguiente.</p>
        <table class="pc-tabla">
            <thead><tr><th>Dentro de</th><th class="c">Baja</th><th class="c">Media</th><th class="c">Alta</th><th></th></tr></thead>
            <tbody>
                @foreach ($r['absolutas'] as $h => $a)
                    @continue($h > 12)
                    <tr><td>{{ $h }} {{ $h === 1 ? 'mes' : 'meses' }}</td>
                        @foreach ($a as $v)<td class="c">{{ $pct($v) }}</td>@endforeach
                        <td><div class="pc-pila">@foreach ($a as $j => $v)<span class="{{ $claseNivel[$j] }}" style="width: {{ 100 * $v }}%;"></span>@endforeach</div></td></tr>
                @endforeach
                <tr class="sugerida"><td>A largo plazo</td>
                    @foreach ($r['pi'] as $v)<td class="c">{{ $pct($v) }}</td>@endforeach
                    <td><div class="pc-pila">@foreach ($r['pi'] as $j => $v)<span class="{{ $claseNivel[$j] }}" style="width: {{ 100 * $v }}%;"></span>@endforeach</div></td></tr>
            </tbody>
        </table>
        <p class="pc-nota">En promedio, <strong>{{ max(1, (int) round(10 * $r['pi'][2])) }} de cada 10 meses</strong> son de demanda alta.
            Después de un mes de demanda alta, otro similar se repite cada {{ number_format($r['retorno'][2], 1) }} meses en promedio.</p>
    </div>

    {{-- De un mes al siguiente (estados) --}}
    <div class="card pc-bloque">
        <h2><i class="fas fa-right-left"></i>¿Cómo cambia la demanda de un mes al siguiente?</h2>
        <p class="pc-texto">Según el historial, esto es lo que suele pasar después de cada tipo de mes.</p>
        <div class="tabla"><table class="pc-tabla">
            <thead><tr><th>Si un mes es de demanda</th><th class="c">El siguiente es baja</th><th class="c">media</th><th class="c">alta</th><th class="c">Suele durar</th></tr></thead>
            <tbody>
                @foreach ($matriz as $i => $fila)
                    <tr @class(['sugerida' => $i === $r['e0']])>
                        <td>{{ $nivel[$i] }}{{ $i === $r['e0'] ? ' (este mes)' : '' }}</td>
                        @foreach ($fila as $v)<td class="c">{{ $v > 0 ? $pct($v) : 'No pasa' }}</td>@endforeach
                        <td class="c">{{ $fila[$i] < 1 ? number_format(1 / (1 - $fila[$i]), 1) . ' meses' : 'Se mantiene' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        <p class="pc-nota">Demanda baja: menos de {{ $param['u1'] + 0 }} % de las camas ocupadas. Media: entre {{ $param['u1'] + 0 }} % y {{ $param['u2'] + 0 }} %. Alta: más de {{ $param['u2'] + 0 }} %.</p>
    </div>
</div>

{{-- Cómo se llega a la sugerencia (árbol de decisión) --}}
<div class="card pc-bloque">
    <h2><i class="fas fa-sitemap"></i>Cómo se llega a la sugerencia</h2>
    <p class="pc-texto">Cada opción puede terminar de tres maneras según la demanda. El promedio pesa cada resultado por la frecuencia con la que se espera ese tipo de mes.</p>
    <div class="pc-arbol">
        <div class="pc-raiz">¿Cuántas camas habilitar?</div>
        <div class="pc-ramas">
            @foreach ($caps as $k => $c)
                <div @class(['pc-rama', 'elegida' => $k === $sug])>
                    <div class="pc-opcion">{{ $camas($k) }}
                        <small>Promedio {{ $bs($largo[$k]) }}</small>
                        @unless (in_array($k, $viables)) <small>No cabe en el límite</small> @endunless
                    </div>
                    <ul>
                        @foreach ($r['pagos'][$k] as $j => $b)
                            <li><span><i class="{{ $claseNivel[$j] }}"></i>Demanda {{ strtolower($nivel[$j]) }} · {{ $pct($r['pi'][$j]) }}</span><strong>{{ $bs($b) }}</strong></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
    <p class="pc-nota">
        Se sugiere <strong>{{ $camas($sug) }}</strong> porque tiene el promedio más alto entre las opciones posibles.
        @if ($r['equilibrio'])
            Conviene más que {{ $camas($r['equilibrio']['menor']) }} mientras la demanda alta aparezca en más del
            {{ number_format(100 * $r['equilibrio']['umbral'], 1) }} % de los meses (hoy: {{ number_format(100 * $r['pi'][2], 1) }} %).
        @endif
    </p>
</div>

{{-- Comparación de opciones --}}
    <div class="card pc-bloque">
        <h2><i class="fas fa-scale-balanced"></i>Comparación de opciones</h2>
        <p class="pc-texto">Resultado mensual estimado de cada opción (ingresos menos costos), considerando la probabilidad de cada nivel de demanda.</p>
        <table class="pc-tabla">
            <thead><tr><th>Opción</th><th class="c">Resultado esperado</th><th class="c">Mes malo</th><th class="c">Mes bueno</th><th class="c">Estabilidad</th></tr></thead>
            <tbody>
                @foreach ($caps as $k => $c)
                    <tr @class(['sugerida' => $k === $sug])>
                        <td>{{ $camas($k) }}{!! in_array($k, $viables) ? '' : ' <small>(fuera del límite)</small>' !!}{!! $k === $sug ? ' <span class="badge activo">sugerida</span>' : '' !!}{!! $k === 0 ? ' <small>(actual)</small>' : '' !!}</td>
                        <td class="c">{{ $bs($largo[$k]) }}</td>
                        <td class="c">{{ $bs(min($r['pagos'][$k])) }}</td>
                        <td class="c">{{ $bs(max($r['pagos'][$k])) }}</td>
                        <td class="c">{{ $estabilidad($k) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

<div class="pc-dos">
    {{-- Según la postura frente al riesgo --}}
    <div class="card pc-bloque">
        <h2><i class="fas fa-compass"></i>Según cómo se quiera enfrentar el riesgo</h2>
        <div class="pc-vista">
            <div>Si se quiere asegurar el peor mes<strong>{{ $lista($r['criterios']['Wald']['elegidas']) }}</strong></div>
            <div>Si se apuesta al mejor escenario<strong>{{ $lista($r['criterios']['Maximax']['elegidas']) }}</strong></div>
            <div>Si se quiere evitar el mayor arrepentimiento<strong>{{ $lista($r['criterios']['Savage']['elegidas']) }}</strong></div>
            <div>Considerando lo que muestra el historial<strong>{{ $camas($sug) }}</strong></div>
        </div>
        <p class="pc-nota">Sin datos, cada postura sugiere algo distinto. El historial de ocupación permite elegir con el resultado esperado.</p>
    </div>

    {{-- Confiabilidad --}}
    <div class="card pc-bloque">
        <h2><i class="fas fa-shield-halved"></i>¿Qué tan confiable es la sugerencia?</h2>
        <p class="pc-texto">Probamos {{ $r['simulacion']['escenarios'] }} formas posibles de cómo podrían ser los próximos {{ $r['simulacion']['meses'] }} meses. De cada 100, en estas fue la mejor cada opción:</p>
        <div class="pc-barras">
            @foreach ($ganaAnual as $k => $v)
                <div class="fila"><span>{{ $camas($k) }}</span>
                    <div class="fondo"><div class="barra {{ $v === max($ganaAnual) ? 'top' : '' }}" style="width: {{ max(1, 100 * $v) }}%;"></div></div>
                    <strong>{{ number_format(100 * $v, 0) }} %</strong></div>
            @endforeach
        </div>
        <p class="pc-nota">
            {{ $r['usaHistorial'] ? 'Calculado con el historial de ocupación del sistema.' : 'Calculado con valores de referencia, porque el historial todavía no tiene suficientes meses de cada nivel de demanda.' }}
            Saber con certeza la demanda de cada mes valdría como máximo {{ $bs($r['informacion']['veip']) }} al mes.
        </p>
    </div>
</div>

{{-- Un año de ejemplo --}}
<div class="card pc-bloque">
    <h2><i class="fas fa-dice"></i>Ejemplo: una de las {{ $r['simulacion']['escenarios'] }} formas posibles</h2>
    <p class="pc-texto">Así se recorre un año mes a mes: se sortea la demanda de cada mes a partir de la del anterior y se anota cuánto dejaría cada opción.</p>
    <div class="tabla"><table class="pc-tabla">
        <thead><tr><th>Mes</th><th class="c">Sorteo</th><th class="c">Demanda</th>@foreach ($caps as $k => $c)<th class="c">{{ $camas($k) }}</th>@endforeach</tr></thead>
        <tbody>
            @foreach ($r['simulacion']['ejemplo'] as $fila)
                <tr><td>{{ ucfirst($fila['mes']) }}</td><td class="c">{{ number_format($fila['azar'], 3) }}</td><td class="c">{{ $nivel[$fila['estado']] }}</td>
                    @foreach ($fila['pagos'] as $b)<td class="c">{{ $bs($b) }}</td>@endforeach</tr>
            @endforeach
            <tr class="sugerida"><td colspan="3">Total del año</td>
                @foreach ($caps as $k => $c)<td class="c">{{ $bs(array_sum(array_map(fn ($f) => $f['pagos'][$k], $r['simulacion']['ejemplo']))) }}</td>@endforeach</tr>
        </tbody>
    </table></div>
    <p class="pc-nota">Un solo año depende de la suerte; por eso la sugerencia se comprueba con {{ $r['simulacion']['escenarios'] }}.</p>
</div>

{{-- Decisión --}}
<div class="card pc-bloque" id="decision">
    <h2><i class="fas fa-stamp"></i>Registrar la decisión</h2>
    <div class="pc-dos">
        <form method="POST" action="{{ route('admin.recomendador.decidir') }}" class="formulario" style="max-width: none;">
            @csrf
            <label>Capacidad que se habilitará</label>
            <select name="alternativa" id="pc-alt" required>
                @foreach ($caps as $k => $c)
                    <option value="{{ $k }}" data-cap="{{ $c }}" data-ve="{{ round($largo[$k], 2) }}" @selected($k === $sug) @disabled(! in_array($k, $viables))>
                        {{ $camas($k) }}{{ $k === $sug ? ' (sugerida)' : '' }}</option>
                @endforeach
            </select>
            <input type="hidden" name="capacidad" id="pc-cap" value="{{ $caps[$sug] }}">
            <input type="hidden" name="valor" id="pc-ve" value="{{ round($largo[$sug], 2) }}">
            <input type="hidden" name="fuente" value="{{ $r['usaHistorial'] ? 'historial' : 'referencia' }}">
            <label>Motivo principal</label>
            <select name="criterio" required>
                @foreach (['Mejor resultado esperado', 'Demanda de los próximos meses', 'Asegurar el peor mes', 'Aprovechar el mejor escenario', 'Evitar el mayor arrepentimiento', 'Otro (ver observación)'] as $c)
                    <option>{{ $c }}</option>
                @endforeach
            </select>
            <label>Observación (opcional)</label>
            <input type="text" name="observacion" maxlength="120" placeholder="Presupuesto, personal disponible, criterio clínico…">
            <button type="submit" class="btn principal"><i class="fas fa-check"></i> Registrar decisión</button>
            <p class="ayuda" style="margin-top: 10px;"><i class="fas fa-clipboard-check"></i> Queda en Auditoría con fecha, hora y usuario.</p>
        </form>
        <div class="tabla">
            <table class="pc-tabla">
                <thead><tr><th>Fecha</th><th>Usuario</th><th>Decisión</th></tr></thead>
                <tbody>
                    @forelse ($decisiones as $d)
                        <tr><td class="nowrap">{{ \Carbon\Carbon::parse($d->FEC_AUD)->format('d/m/Y H:i') }}</td><td>{{ $d->USR_USR }}</td><td>{{ $d->DET_AUD }}</td></tr>
                    @empty
                        <tr><td colspan="3"><div class="vacio"><i class="fas fa-stamp"></i>Aún no hay decisiones registradas.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Ajustes --}}
<form method="GET" action="{{ route('admin.recomendador') }}" class="card pc-bloque">
    <details class="pc-ajustes" @if (request()->query()) open @endif>
        <summary><i class="fas fa-sliders" style="color: var(--cies); margin-right: 6px;"></i>Ajustes del análisis</summary>

        <div class="pc-param">
            <div><label>Camas de referencia para medir la ocupación</label><input type="number" name="capRef" min="1" max="500" value="{{ $param['capRef'] }}"></div>
            <div><label>Demanda baja por debajo de (%)</label><input type="number" step="1" name="u1" value="{{ $param['u1'] + 0 }}"></div>
            <div><label>Demanda alta por encima de (%)</label><input type="number" step="1" name="u2" value="{{ $param['u2'] + 0 }}"></div>
            <div><label>Meses a planificar</label><input type="number" name="n" min="1" max="12" value="{{ $param['n'] }}"></div>
            <div><label>Situación de este mes</label>
                <select name="inicio">
                    <option value="auto" @selected($param['inicio'] === 'auto')>Según la ocupación registrada</option>
                    @foreach ($nivel as $i => $nv)
                        <option value="{{ $i }}" @selected($param['inicio'] === (string) $i)>Demanda {{ strtolower($nv) }}</option>
                    @endforeach
                </select></div>
            <div><label>Datos para el cálculo</label>
                <select name="fuente">
                    <option value="auto" @selected($param['fuente'] === 'auto')>Historial si es suficiente</option>
                    <option value="historial" @selected($param['fuente'] === 'historial')>Solo el historial</option>
                    <option value="referencia" @selected($param['fuente'] === 'referencia')>Valores de referencia</option>
                </select></div>
            <div><label>Máximo de camas que caben en la sala</label><input type="number" name="cmax" min="1" max="500" value="{{ $param['cmax'] }}"></div>
            <div><label>Presupuesto mensual de costo fijo (Bs.)</label><input type="number" step="1" min="0" name="presupuesto" value="{{ $param['presupuesto'] }}" placeholder="Sin límite"></div>
            <div><label>Meses mínimos de cada nivel</label><input type="number" name="nmin" min="1" max="24" value="{{ $param['nmin'] }}"></div>
            <div><label>Cómo estimar el resultado</label>
                <select name="modo" onchange="document.querySelectorAll('[data-modo]').forEach(el => el.style.display = el.dataset.modo === this.value ? '' : 'none')">
                    <option value="costos" @selected($modo === 'costos')>Con la tarifa y los costos</option>
                    <option value="matriz" @selected($modo === 'matriz')>Ingresar el resultado de cada opción</option>
                </select></div>
        </div>

        <div class="pc-matriz">
            <label>Opciones de capacidad (camas)</label>
            <div class="pc-tres" style="margin-bottom: 14px; max-width: 420px;">
                @foreach ($caps as $c)
                    <div><input type="number" name="cap[]" min="1" max="500" value="{{ $c }}"></div>
                @endforeach
            </div>

            <div data-modo="matriz" @style(['display: none' => $modo !== 'matriz'])>
                <label>Resultado mensual estimado de cada opción (Bs.)</label>
                <table class="pc-tabla" style="max-width: 640px;">
                    <thead><tr><th>Opción</th>@foreach ($nivel as $nv)<th class="c">Demanda {{ strtolower($nv) }}</th>@endforeach</tr></thead>
                    <tbody>
                        @foreach ($r['pagos'] as $k => $fila)
                            <tr><td>{{ $camas($k) }}</td>
                                @foreach ($fila as $j => $b)
                                    <td><input type="number" step="1" name="b[{{ $k }}][{{ $j }}]" value="{{ $b + 0 }}"></td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div data-modo="costos" @style(['display: none' => $modo !== 'costos'])>
                <div class="pc-tres" style="max-width: 640px;">
                    <div><label>Tarifa por día-cama (Bs.)</label><input type="number" step="1" name="ic" value="{{ $costos['ic'] + 0 }}"></div>
                    <div><label>Costo fijo por cama al mes (Bs.)</label><input type="number" step="1" name="cf" value="{{ $costos['cf'] + 0 }}"></div>
                    <div><label>Costo de atención por día-cama (Bs.)</label><input type="number" step="1" name="cv" value="{{ $costos['cv'] + 0 }}"></div>
                </div>
                <label style="margin-top: 12px;">Camas que se necesitan en promedio (incluye pacientes que no consiguen cama)</label>
                <div class="pc-tres" style="max-width: 640px;">
                    @foreach ($costos['dem'] as $j => $d)
                        <div><small>Demanda {{ strtolower($nivel[$j]) }}</small><input type="number" step="0.1" name="dem[]" value="{{ $d }}"></div>
                    @endforeach
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 8px; margin-top: 16px;">
            <button type="submit" class="btn principal"><i class="fas fa-rotate"></i> Actualizar sugerencia</button>
            <a href="{{ route('admin.recomendador') }}" class="btn">Restablecer</a>
        </div>
        <p class="pc-nota">La tarifa y los costos por defecto son valores de referencia; actualízalos con los datos de la administración de la clínica.</p>
    </details>
</form>
@endsection

@push('scripts')
<script>
    document.getElementById('pc-alt')?.addEventListener('change', function () {
        const op = this.options[this.selectedIndex];
        document.getElementById('pc-cap').value = op.dataset.cap;
        document.getElementById('pc-ve').value = op.dataset.ve;
    });
</script>
@endpush
