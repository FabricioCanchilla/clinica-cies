@extends('layouts.admin')

@section('titulo', 'Reporte del paciente')

@php
    $bs = fn ($n) => 'Bs ' . number_format((float) $n, 2, '.', ',');
    $f = fn ($d, $fmt = 'd/m/Y') => $d ? \Carbon\Carbon::parse($d)->format($fmt) : '—';
    $r = $resumen;
    // Solo presentación: tono de color fijo por texto e iniciales
    $tonos = [['#2F5A40', '#E3EFE7'], ['#8A4A1D', '#FBEFE5'], ['#1E6E64', '#E1F3F0'], ['#7A5A12', '#FBF3E0'], ['#34507A', '#E6EDF7'], ['#7A3956', '#F6E7EE']];
    $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
    $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/\s+/', trim(preg_replace('/^(Dra?|Lic)\.?\s+/u', '', (string) $texto))))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
    $maxMed = max(1, (int) collect($medicos)->max('visitas'));
    $icoMetodo = function ($m) {
        $m = mb_strtolower((string) $m);
        return match (true) {
            str_contains($m, 'qr')       => 'fa-qrcode',
            str_contains($m, 'tarjeta')  => 'fa-credit-card',
            str_contains($m, 'efectivo') => 'fa-money-bill-wave',
            str_contains($m, 'transfer') => 'fa-building-columns',
            default                      => 'fa-wallet',
        };
    };
@endphp

@push('head')
<style>
    .ficha { display: grid; grid-template-columns: auto 1fr auto; gap: 24px; align-items: center; background: linear-gradient(115deg, #eef5f0 0%, #fff 62%);
             border: 1px solid var(--cies-borde); border-radius: 18px; padding: 26px 28px; margin: 18px 0 22px; position: relative; overflow: hidden; box-shadow: var(--sombra); }
    .ficha::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background: var(--naranja); }
    .ficha-av { width: 76px; height: 76px; border-radius: 50%; background: var(--cies-dark); color: #fff; display: grid; place-items: center; font-size: 30px;
                box-shadow: 0 0 0 5px #fff, 0 0 0 6px var(--cies-borde); }
    .ficha h1 { font-size: 28px; color: var(--cies-prof); margin-bottom: 6px; }
    .ficha-ids { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; }
    .ficha-ids span { font-size: 12.5px; font-weight: 600; padding: 4px 10px; border-radius: 999px; background: #fff; border: 1px solid var(--borde); color: #3e4a44; }
    .ficha-ids span.codigo { background: var(--cies-dark); border-color: var(--cies-dark); color: #fff; }
    .ficha-datos { display: flex; flex-wrap: wrap; gap: 8px 22px; font-size: 14px; color: #3e4a44; }
    .ficha-datos span { display: inline-flex; align-items: center; gap: 8px; }
    .ficha-datos i { width: 26px; height: 26px; border-radius: 8px; display: grid; place-items: center; background: #fff; border: 1px solid var(--borde); color: var(--naranja); font-size: 12px; }
    .ficha .alerta { margin: 0; max-width: 290px; }
    .lienzo.reporte { height: 360px; }
    h2.seccion { margin: 6px 0 12px; }
    @media (max-width: 900px) { .ficha { grid-template-columns: 1fr; } }
    /* --- Secciones del reporte (solo presentación) --- */
    .rp-scroll { max-height: 520px; overflow-y: auto; border-radius: 14px; }
    .rp-scroll.corto { max-height: 420px; }
    .rp-scroll table thead th { position: sticky; top: 0; z-index: 1; }
    .rp-fecha { display: flex; flex-direction: column; line-height: 1.3; white-space: nowrap; }
    .rp-fecha b { color: var(--titulo); }
    .rp-fecha small { font-size: 12px; color: var(--suave); }
    .rp-fecha small .codigo { font-size: 11px; padding: 1px 6px; margin-left: 2px; }
    .rp-dx { font-weight: 700; color: var(--titulo); }
    .rp-esp { font-weight: 600; color: var(--titulo); }
    .rp-lista { display: grid; gap: 10px; max-height: 560px; overflow-y: auto; padding-right: 4px; }
    .rp-receta { border: 1px solid var(--borde); border-left: 4px solid var(--naranja); border-radius: 12px; padding: 12px 14px; background: #fff; }
    .rp-receta:nth-child(even) { background: #fffbf8; }
    .rp-receta-cab { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 10px; font-size: 13.5px; color: var(--suave); }
    .rp-receta-cab strong { font-family: 'SFMono-Regular', Consolas, monospace; font-size: 12.5px; color: var(--naranja-dark); background: var(--naranja-bg); border: 1px solid #f0d3bb; padding: 2px 8px; border-radius: 6px; }
    .rp-receta-cab .badge { font-size: 10.5px; }
    .rp-receta-cab small { margin-left: auto; display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; color: #3e4a44; font-weight: 600; }
    .rp-receta-cab small::before { content: "\f0f0"; font-family: 'Font Awesome 6 Free'; font-weight: 900; font-size: 11px; color: var(--cies); }
    .rp-receta ul { list-style: none; margin: 8px 0 0 !important; padding: 0; display: grid; gap: 4px; }
    .rp-receta li { position: relative; padding-left: 22px; font-size: 13px; color: var(--texto); }
    .rp-receta li::before { content: "\f484"; font-family: 'Font Awesome 6 Free'; font-weight: 900; position: absolute; left: 0; top: 1px; font-size: 11px; color: var(--cies); }
    .rp-tabla td { vertical-align: middle; }
    .rp-estado { display: inline-flex; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .03em; white-space: nowrap;
        background: #f1f3f2; color: #66736c; border: 1px solid #dde3e0; }
    .rp-estado.listo, .rp-estado.confirmado, .rp-estado.completada, .rp-estado.entregado, .rp-estado.recibido { background: #e3f1e8; color: #25603d; border-color: #c3dfcc; }
    .rp-estado.muestra-tomada, .rp-estado.en-proceso, .rp-estado.activa { background: #fbf3e0; color: #7a5a12; border-color: #efd9a6; }
    .rp-estado.pendiente { background: #fbeee3; color: #8a4a1d; border-color: #f0d3bb; }
    .rp-estado.cancelado, .rp-estado.anulado, .rp-estado.rechazado, .rp-estado.anulada { background: #fde8e8; color: #b42323; border-color: #f4c2c2; }
    .rp-tipo { display: inline-flex; padding: 3px 10px; border-radius: 999px; font-size: 12.5px; font-weight: 600; background: #fbeee3; color: #8a4a1d; border: 1px solid #f0d3bb; }
    .rp-tipo.saldo { background: #e3f1e8; color: #25603d; border-color: #c3dfcc; }
    .rp-monto { color: var(--cies-prof); font-variant-numeric: tabular-nums; }
    .rp-metodo { display: inline-flex; align-items: center; gap: 8px; }
    .rp-metodo i { width: 26px; height: 26px; border-radius: 8px; display: grid; place-items: center; font-size: 12px; background: #eef2f0; color: #55625b; }
    .rp-critico { color: #b42323; font-weight: 700; }
</style>
@endpush

@section('contenido')
    @include('partials.graficos')

    <div class="card-cabecera">
        <div>
            <h1>{{ $propio ? 'Mi reporte de atención' : 'Reporte del paciente' }}</h1>
            <p class="sub" style="margin-bottom: 0;">Actividad completa en la Clínica CIES La Paz · generado el {{ now()->format('d/m/Y H:i') }}</p>
        </div>
        <div class="acciones no-imprimir">
            <a href="{{ $pdfUrl }}" target="_blank" class="btn acento"><i class="fas fa-file-pdf"></i> Descargar PDF</a>
            <button type="button" class="btn" onclick="window.print()"><i class="fas fa-print"></i> Imprimir</button>
            @unless ($propio)
                <a href="{{ route('reportes.pacientes') }}" class="btn"><i class="fas fa-arrow-left"></i> Otro paciente</a>
            @endunless
        </div>
    </div>

    <div class="ficha">
        <div class="ficha-av">
            <i class="fas fa-{{ $p->SEX_PAC === 'F' ? 'person-dress' : 'person' }}"></i>
        </div>
        <div>
            <h1>{{ $p->NOM_PAC }} {{ $p->APE_PAC }}</h1>
            <div class="ficha-ids">
                <span class="codigo">{{ $p->COD_PAC }}</span><span>CI {{ $p->CI_PAC }}</span><span>{{ $p->EDAD }} años</span>
                <span>{{ $p->SEX_PAC === 'F' ? 'Femenino' : 'Masculino' }}</span><span>{{ $p->ESTCIV_PAC }}</span>
            </div>
            <div class="ficha-datos">
                <span><i class="fas fa-phone"></i>{{ $p->TEL_PAC }}</span>
                <span><i class="fas fa-envelope"></i>{{ $p->COR_PAC }}</span>
                <span><i class="fas fa-location-dot"></i>{{ $p->DIR_PAC }}</span>
                @if ($historia)<span><i class="fas fa-folder-open"></i>Historia clínica {{ $historia->NRO_HIS }} (abierta el {{ $f($historia->FECAPE_HIS) }})</span>@endif
            </div>
        </div>
        @if ($alergias->isNotEmpty())
            <div class="alerta error" style="margin:0; max-width: 280px;">
                <strong><i class="fas fa-triangle-exclamation"></i> Alergias</strong><br>
                @foreach ($alergias as $a){{ $a->DES_ALE }} ({{ $a->SEV_ALE }})@if (!$loop->last), @endif @endforeach
            </div>
        @endif
    </div>

    <div class="kpis">
        <div class="kpi"><i class="fas fa-calendar-check ico"></i><div class="v">{{ $r['atendidas'] }}</div><div class="t">Visitas atendidas</div><div class="d" style="color:var(--suave);">de {{ $r['citas'] }} citas agendadas</div></div>
        <div class="kpi"><i class="fas fa-stethoscope ico"></i><div class="v chico">{{ $r['especialidad'] ?? '—' }}</div><div class="t">Especialidad que más visita</div></div>
        <div class="kpi"><i class="fas fa-clock-rotate-left ico"></i><div class="v mediano">{{ $f($r['primera']) }}</div><div class="t">Primera visita</div><div class="d" style="color:var(--suave);">Última: {{ $f($r['ultima']) }}</div></div>
        <div class="kpi"><i class="fas fa-calendar-day ico"></i><div class="v mediano">{{ $r['proxima'] ? $f($r['proxima']->FEC_CIT) . ' ' . substr($r['proxima']->HOR_CIT, 0, 5) : '—' }}</div><div class="t">Próxima cita</div>
            @if ($r['proxima'])<div class="d" style="color:var(--suave);">{{ $r['proxima']->DES_ESP }}</div>@endif</div>
        <div class="kpi"><i class="fas fa-user-xmark ico"></i><div class="v">{{ $r['inasistencias'] }} / {{ $r['canceladas'] }}</div><div class="t">Inasistencias / cancelaciones</div></div>
        <div class="kpi"><i class="fas fa-sack-dollar ico"></i><div class="v mediano">{{ $bs($r['pagado']) }}</div><div class="t">Total pagado</div></div>
    </div>

    <div class="graficos">
        <div class="card">
            <h2><i class="fas fa-chart-column"></i>Visitas por mes</h2>
            <p class="nota">Últimos 12 meses.</p>
            <div class="lienzo reporte"><canvas id="g-meses"></canvas></div>
        </div>
        <div class="card">
            <h2><i class="fas fa-stethoscope"></i>Especialidades que visitó</h2>
            <p class="nota">Atenciones por especialidad.</p>
            <div class="lienzo reporte"><canvas id="g-esp"></canvas></div>
        </div>
    </div>

    @if ($medicos->isNotEmpty())
        <div class="card tarjeta-seccion" style="margin-bottom: 24px;">
            <div class="ts-cab"><h2><i class="fas fa-user-doctor"></i> Médicos que lo atendieron</h2></div>
            <div class="ts-cuerpo">
            <table>
                <thead><tr><th>Médico</th><th>Especialidad</th><th class="derecha">Visitas</th></tr></thead>
                <tbody>
                    @foreach ($medicos as $m)
                        <tr>
                            <td><div class="persona" data-ini="{{ $iniciales($m['nombre']) }}" style="{{ $estilo($m['nombre']) }}"><strong>{{ $m['nombre'] }}</strong></div></td>
                            <td><span class="etq" style="{{ $estilo($m['especialidad']) }}">{{ $m['especialidad'] }}</span></td>
                            <td class="derecha"><div class="avance derecha"><span class="barra"><span style="width: {{ round($m['visitas'] * 100 / $maxMed) }}%"></span></span><strong>{{ $m['visitas'] }}</strong></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>
    @endif

    <div class="card tarjeta-seccion" style="margin-bottom: 24px;">
        <div class="ts-cab"><h2><i class="fas fa-calendar-check"></i> Citas y consultas ({{ $citas->count() }})</h2></div>
        <div class="ts-cuerpo">
        <div class="tabla rp-scroll">
        <table class="rp-tabla">
            <thead><tr><th>Fecha</th><th>Especialidad · Médico</th><th>Motivo</th><th>Diagnóstico y plan</th><th>Estado</th></tr></thead>
            <tbody>
                @forelse ($citas as $c)
                    <tr>
                        <td class="nowrap"><span class="rp-fecha"><b>{{ $f($c->FEC_CIT) }}</b><small>{{ substr($c->HOR_CIT, 0, 5) }} · {{ $c->COD_CIT }}</small></span></td>
                        <td><span class="rp-esp">{{ $c->DES_ESP }}</span><br><small>{{ $c->TIT_EMP }} {{ $c->NOM_EMP }} {{ $c->APE_EMP }}</small></td>
                        <td>{{ $c->MOT_CIT }}</td>
                        <td>@if ($c->DIA_CNS)<strong class="rp-dx">{{ $c->DIA_CNS }}</strong><br><small>{{ $c->PLA_CNS }}</small>@else<small>—</small>@endif</td>
                        <td><span class="badge estado-{{ \Illuminate\Support\Str::slug($c->EST_CIT) }}">{{ $c->EST_CIT }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="ts-vacio"><i class="fas fa-calendar"></i>Sin citas registradas.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        </div>
    </div>

    <div class="graficos">
        <div class="card tarjeta-seccion naranja" style="margin-bottom: 0;">
            <div class="ts-cab"><h2><i class="fas fa-prescription"></i> Recetas ({{ $recetas->count() }})</h2></div>
            <div class="ts-cuerpo"><div class="rp-lista">
            @forelse ($recetas as $rc)
                <div class="rp-receta">
                    <div class="rp-receta-cab"><strong>{{ $rc->COD_REC }}</strong> · {{ $f($rc->FEC_REC) }} · <span class="rp-estado {{ \Illuminate\Support\Str::slug((string) $rc->EST_REC) }}">{{ $rc->EST_REC }}</span>
                    <small>{{ $rc->TIT_EMP }} {{ $rc->APE_EMP }}</small></div>
                    <ul>
                        @foreach ($rc->ITEMS as $it)
                            <li>{{ $it->DES_MED }} — {{ $it->DOS_DRE }} cada {{ $it->FRE_DRE }} h por {{ $it->DUR_DRE }} días</li>
                        @endforeach
                    </ul>
                </div>
            @empty
                <div class="ts-vacio"><i class="fas fa-prescription-bottle"></i>Sin recetas.</div>
            @endforelse
            </div></div>
        </div>
        <div class="card tarjeta-seccion" style="margin-bottom: 0;">
            <div class="ts-cab"><h2><i class="fas fa-vials"></i> Exámenes ({{ $examenes->count() }})</h2></div>
            <div class="ts-cuerpo"><div class="rp-scroll" style="max-height: 560px;">
            <table class="rp-tabla">
                <tbody>
                    @forelse ($examenes as $e)
                        <tr>
                            <td class="nowrap"><b>{{ $f($e->FEC_ORD) }}</b></td>
                            <td><span class="rp-esp">{{ $e->NOM_SRV }}</span>@if ($e->PRI_ORD === 'Urgente') <span class="badge critica">Urgente</span>@endif<br><small>{{ $e->IND_ORD }}</small></td>
                            <td><span class="rp-estado {{ \Illuminate\Support\Str::slug((string) $e->EST_ORD) }}">{{ $e->EST_ORD }}</span>@if ($e->EST_RES)<br><small>Resultado {{ strtolower($e->EST_RES) }}@if ($e->CRI_RES) · <span class="rp-critico">valor crítico</span>@endif</small>@endif</td>
                        </tr>
                    @empty
                        <tr><td><div class="ts-vacio"><i class="fas fa-flask"></i>Sin exámenes.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
            </div></div>
        </div>
    </div>

    <div class="card tarjeta-seccion" style="margin-bottom: 24px;">
        <div class="ts-cab"><h2><i class="fas fa-receipt"></i> Pagos ({{ $pagos->count() }})</h2></div>
        <div class="ts-cuerpo">
        <div class="tabla rp-scroll corto">
        <table class="rp-tabla">
            <thead><tr><th>Fecha</th><th>Concepto</th><th>Tipo</th><th>Método</th><th class="derecha">Monto</th><th>Estado</th></tr></thead>
            <tbody>
                @forelse ($pagos as $pg)
                    <tr>
                        <td class="nowrap"><b>{{ $f($pg->FEC_PAG, 'd/m/Y H:i') }}</b></td>
                        <td>{{ $pg->NOM_SRV }} <small>({{ $pg->COD_CIT }})</small></td>
                        <td><span @class(['rp-tipo', 'saldo' => $pg->TIP_PAG !== 'Adelanto'])>{{ $pg->TIP_PAG === 'Adelanto' ? 'Anticipo' : 'Saldo' }}</span></td>
                        <td><span class="rp-metodo"><i class="fas {{ $icoMetodo($pg->DES_MET) }}"></i>{{ $pg->DES_MET }}</span></td>
                        <td class="derecha"><strong class="rp-monto">{{ $bs($pg->MON_PAG) }}</strong></td>
                        <td><span class="rp-estado {{ \Illuminate\Support\Str::slug((string) $pg->EST_PAG) }}">{{ $pg->EST_PAG }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="ts-vacio"><i class="fas fa-wallet"></i>Sin pagos.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        </div>
    </div>

    @if ($internaciones->isNotEmpty() || $insumos->isNotEmpty())
        <div class="graficos">
            <div class="card tarjeta-seccion naranja" style="margin-bottom: 0;">
                <div class="ts-cab"><h2><i class="fas fa-bed"></i> Internaciones ({{ $internaciones->count() }})</h2></div>
                <div class="ts-cuerpo">
                <table class="rp-tabla">
                    <tbody>
                        @forelse ($internaciones as $i)
                            <tr>
                                <td class="nowrap">{{ $f($i->FECING_INT) }} → {{ $i->FECALT_INT ? $f($i->FECALT_INT) : 'internado' }}</td>
                                <td>{{ $i->MOT_INT }}@if (!empty($i->AIS_INT))<br><span class="badge critica">Aislamiento: {{ $i->AIS_INT }}</span>@endif
                                    <br><small>{{ $i->NOM_SAL }}, cama {{ $i->NRO_CAM }} · {{ $i->TIT_EMP }} {{ $i->APE_EMP }}</small></td>
                            </tr>
                        @empty
                            <tr><td><div class="ts-vacio"><i class="fas fa-bed"></i>Sin internaciones.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
            <div class="card tarjeta-seccion" style="margin-bottom: 0;">
                <div class="ts-cab"><h2><i class="fas fa-hand-holding-medical"></i> Insumos entregados por familiares ({{ $insumos->count() }})</h2></div>
                <div class="ts-cuerpo">
                <table class="rp-tabla">
                    <tbody>
                        @forelse ($insumos as $in)
                            <tr><td class="nowrap"><b>{{ $f($in->FEC_INS) }}</b></td><td>{{ $in->DES_MED }} × {{ $in->CAN_INS }}<br><small>Entregó {{ $in->NOM_ENT }} {{ $in->APE_ENT }}</small></td><td><span class="rp-estado {{ \Illuminate\Support\Str::slug((string) $in->EST_INS) }}">{{ $in->EST_INS }}</span></td></tr>
                        @empty
                            <tr><td><div class="ts-vacio"><i class="fas fa-box-open"></i>Sin insumos.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    CIES.barras('g-meses', @json(array_keys($porMes)), { 'Visitas': @json(array_values($porMes)) }, { colores: (v => v.map(x => x === Math.max(...v) && x > 0 ? '#CC783C' : '#7FA58C'))(@json(array_values($porMes))) });
    CIES.dona('g-esp', @json($porEspecialidad->keys()), @json($porEspecialidad->values()));
</script>
@endpush
