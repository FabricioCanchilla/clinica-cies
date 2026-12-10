@extends('layouts.admin')

@section('titulo', 'Pacientes internados')

@push('head')
<style>
    /* ===== Pacientes internados: presentación ===== */
    .en-cama { display: inline-grid; place-items: center; min-width: 38px; height: 38px; padding: 0 8px; border-radius: 11px; background: var(--cies-bg); border: 1px solid var(--cies-borde);
        color: var(--cies-prof); font-weight: 800; font-size: 15px; font-variant-numeric: tabular-nums; }
    .en-tabla td { vertical-align: middle; }
    .en-tabla .en-hora strong { font-size: 15px; color: var(--cies-prof); font-variant-numeric: tabular-nums; }
    .en-pac { font-weight: 600; color: var(--titulo); }
    .en-signos { font-variant-numeric: tabular-nums; color: var(--titulo); font-weight: 600; }
    .en-tabla .badge { margin: 2px 4px 2px 0; }
    .en-tabla .badge.critica { background: #fdeceb; color: #a3302b; border: 1px solid #f4c2c2; }
    .en-tabla .badge.media { background: #fbf3e0; color: #7a5a12; border: 1px solid #efd9a6; }
    .en-tabla .badge.alta { background: #f6e6dc; color: #7f3f1a; border: 1px solid #ebc9b3; }
    .en-tabla tbody tr.en-atrasada td:first-child { box-shadow: inset 3px 0 0 #C0504D; }
    .en-tabla small { color: var(--suave); }
</style>
@endpush

@section('contenido')
<div data-vivo>
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-bed-pulse"></i></div>
        <div class="enc-txt">
    <h1>Pacientes internados</h1>
    <p class="sub">Turno {{ $turno }} · signos vitales, dosis (5 correctos), notas, balance hídrico y cambio de turno. La pantalla se actualiza sola.</p>
        </div>
    </div>

    <div class="card tarjeta-seccion naranja" style="margin-bottom: 24px;">
        <div class="ts-cab"><h2><i class="fas fa-bell"></i> Alertas de dosificación (RF034)</h2></div>
        <div class="ts-cuerpo">
        @if ($alertas->isEmpty())
            <div class="ts-vacio"><i class="fas fa-circle-check"></i> No hay dosis pendientes en la próxima hora.</div>
        @else
            <div class="tabla">
                <table class="en-tabla">
                    <thead><tr><th>Hora</th><th>Cama</th><th>Paciente</th><th>Medicamento</th><th>Estado</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($alertas as $a)
                        <tr @class(['en-atrasada' => $a->ATRASADA])>
                            <td class="nowrap en-hora"><strong>{{ \Carbon\Carbon::parse($a->FECPRG_DOS)->format('H:i') }}</strong> <small>{{ \Carbon\Carbon::parse($a->FECPRG_DOS)->format('d/m') }}</small></td>
                            <td><span class="en-cama">{{ $a->NRO_CAM }}</span></td>
                            <td><span class="en-pac">{{ $a->APE_PAC }}, {{ $a->NOM_PAC }}</span></td>
                            <td>{{ $a->DES_MED }} · {{ $a->DOS_DOS }} · {{ $a->DES_VIA }}</td>
                            <td>@if ($a->ATRASADA)<span class="badge critica">Atrasada</span>@else<span class="badge media">Próxima</span>@endif</td>
                            <td><a class="btn sm principal" href="{{ route('enfermeria.internaciones.show', $a->COD_INT) }}#dosis">Atender</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        </div>
    </div>

    <div class="card tarjeta-seccion">
        <div class="ts-cab"><h2><i class="fas fa-bed-pulse"></i> Internados ({{ $internados->count() }})</h2></div>
        <div class="ts-cuerpo">
        @if ($internados->isEmpty())
            <div class="ts-vacio"><i class="fas fa-bed"></i> No hay pacientes internados. Se internan desde <a href="{{ route('enfermeria.camas') }}">Camas e internación</a>.</div>
        @else
            <div class="tabla">
            <table class="en-tabla">
                <thead><tr><th>Cama</th><th>Paciente</th><th>Motivo</th><th>Últimos signos</th><th>Dosis</th><th></th></tr></thead>
                <tbody>
                @foreach ($internados as $i)
                    <tr>
                        <td><strong class="en-cama">{{ $i->NRO_CAM }}</strong><br><small>{{ $i->NOM_SAL }}</small></td>
                        <td>
                            <span class="en-pac">{{ $i->APE_PAC }}, {{ $i->NOM_PAC }}</span><br><small>CI {{ $i->CI_PAC }} · {{ $i->TIT_EMP }} {{ $i->APE_EMP }}</small>
                            @if ($i->ALERGIAS)<br><span class="badge critica"><i class="fas fa-allergies"></i> {{ implode(', ', $i->ALERGIAS) }}</span>@endif
                            @if (!empty($i->AIS_INT))<br><span class="badge alta">Aislamiento {{ $i->AIS_INT }}</span>@endif
                        </td>
                        <td>{{ $i->MOT_INT }}<br><small>desde {{ \Carbon\Carbon::parse($i->FECING_INT)->format('d/m/Y H:i') }}</small></td>
                        <td>
                            @if ($i->SIGNO)
                                <span class="en-signos">PA {{ $i->SIGNO->SIS_SIV }}/{{ $i->SIGNO->DIA_SIV }} · P {{ $i->SIGNO->PUL_SIV }} · {{ $i->SIGNO->TEM_SIV }} °C</span>
                                <br><small>{{ \Carbon\Carbon::parse($i->SIGNO->FEC_SIV)->diffForHumans() }}</small>
                            @else
                                <span class="badge media">Sin registro</span>
                            @endif
                        </td>
                        <td>
                            @if ($i->ATRASADAS)<span class="badge critica">{{ $i->ATRASADAS }} atrasada(s)</span>@endif
                            @if ($i->PENDIENTES)<span class="badge media">{{ $i->PENDIENTES }} en la próxima hora</span>@endif
                            @if (!$i->PENDIENTES && !$i->ATRASADAS)<small>Al día</small>@endif
                        </td>
                        <td><a class="btn sm principal" href="{{ route('enfermeria.internaciones.show', $i->COD_INT) }}"><i class="fas fa-notes-medical"></i> Abrir</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            </div>
        @endif
        </div>
    </div>
</div>

    @php
        $panel = app(\App\Services\IndicadoresRolService::class)->enfermeria();
        // Solo presentación: colores de los gráficos con la paleta de la clínica (los datos no cambian).
        $tonoVerde = function ($v, $max) {
            $t = $max > 0 ? $v / $max : 0; $a = [168, 197, 178]; $b = [47, 90, 64];
            return sprintf('#%02x%02x%02x', ...array_map(fn ($x, $y) => (int) round($x + ($y - $x) * $t), $a, $b));
        };
        $coloresCama = ['Disponible' => '#4C7D5F', 'Ocupada' => '#C0504D', 'Limpieza' => '#E0A93B'];
        foreach ($panel['graficos'] as $g => $gr) {
            if ($gr['id'] === 'en-camas' && !empty($gr['etiquetas'])) {
                $panel['graficos'][$g]['op']['colores'] = array_map(fn ($e) => $coloresCama[$e] ?? '#9AA5A0', $gr['etiquetas']);
            } elseif ($gr['id'] === 'en-dosis') {
                $panel['graficos'][$g]['op']['colores'] = ['#4C7D5F', '#C0504D'];
            }
        }
    @endphp
    <h2 class="seccion"><i class="fas fa-chart-column"></i> Indicadores</h2>
    @include('partials.panel-graficos', ['panel' => $panel])
@endsection
