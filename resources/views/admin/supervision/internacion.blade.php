@extends('layouts.admin')

@section('titulo', 'Internación')

@php
    // Solo presentación: tono de color fijo por texto e iniciales
    $tonos = [['#2F5A40', '#E3EFE7'], ['#8A4A1D', '#FBEFE5'], ['#1E6E64', '#E1F3F0'], ['#7A5A12', '#FBF3E0'], ['#34507A', '#E6EDF7'], ['#7A3956', '#F6E7EE']];
    $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
    $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
    $slug = fn ($texto) => \Illuminate\Support\Str::slug((string) $texto);
@endphp

@section('contenido')
    <div class="encabezado-pagina naranja">
        <div class="enc-ico"><i class="fas fa-bed"></i></div>
        <div class="enc-txt">
            <h1>Internación</h1>
            <p class="sub">Estado de las camas (RN39), limpiezas pendientes y aislamientos (solo lectura). Las gestiona enfermería.</p>
        </div>
    </div>

    @php
        $resumenCamas = ['Disponible' => ['#3b6449', '#e3efe7', 'fa-bed'], 'Ocupada' => ['#b42323', '#fde8e8', 'fa-bed-pulse'], 'Limpieza' => ['#a4661a', '#fbf0dc', 'fa-broom']];
        $totalCamas = array_sum(array_map(fn ($est) => (int) ($porEstado[$est] ?? 0), array_keys($resumenCamas)));
    @endphp
    <div class="camas-resumen">
        @foreach ($resumenCamas as $est => [$color, $fondo, $ico])
            @php $n = (int) ($porEstado[$est] ?? 0); $pct = $totalCamas ? round($n * 100 / $totalCamas) : 0; @endphp
            <div class="cama-tarjeta" style="--c:{{ $color }};--cb:{{ $fondo }}">
                <div class="fila-sup"><span class="num">{{ $n }}</span><span class="ico"><i class="fas {{ $ico }}"></i></span></div>
                <div class="lbl">Camas «{{ $est }}»</div>
                <div class="barra-cama"><span style="width: {{ $pct }}%"></span></div>
                <small>{{ $pct }} % de las camas</small>
            </div>
        @endforeach
    </div>

    <h2 class="seccion naranja"><i class="fas fa-bed"></i>Camas</h2>
    <div class="card lista-card" style="overflow-x: auto; margin-bottom: 28px;">
        @if ($camas->isEmpty())
            <div class="vacio-compacto"><div class="ico"><i class="fas fa-bed"></i></div><p class="sub">No hay camas con esos criterios.</p></div>
        @else
            <table>
                <thead><tr><th>Sala</th><th>Cama</th><th>Estado</th><th>Paciente internado</th><th>Desde</th><th>Limpieza / aislamiento</th></tr></thead>
                <tbody>
                    @foreach ($camas as $c)
                        <tr>
                            <td class="sala"><strong>{{ $c->NOM_SAL }}</strong><small><i class="fas fa-location-dot"></i>{{ $c->UBI_SAL }}</small></td>
                            <td><span class="nro-cama">{{ $c->NRO_CAM }}</span></td>
                            <td><span class="badge estado-{{ $slug($c->EST_CAM) }}">{{ $c->EST_CAM }}</span></td>
                            <td>@if ($c->NOM_PAC)<div class="persona" data-ini="{{ $iniciales($c->NOM_PAC . ' ' . $c->APE_PAC) }}" style="{{ $estilo($c->NOM_PAC . $c->APE_PAC) }}"><strong>{{ $c->NOM_PAC . ' ' . $c->APE_PAC }}</strong></div>@else—@endif</td>
                            <td>@if ($c->FECING_INT)<span class="con-icono"><i class="fas fa-calendar-day"></i>{{ \Carbon\Carbon::parse($c->FECING_INT)->format('d/m/Y H:i') }}</span>@else—@endif</td>
                            <td>
                                @if ($c->AIS_INT)<span class="badge critica">Aislamiento: {{ $c->AIS_INT }}</span><br>@endif
                                @if ($c->LIMPIEZA)
                                    <span class="badge {{ $c->LIMPIEZA->TIP_LIM === 'Terminal' ? 'critica' : 'media' }}">{{ $c->LIMPIEZA->TIP_LIM }} · {{ $c->LIMPIEZA->EST_LIM }}</span>
                                    <br><small>{{ $c->LIMPIEZA->MOT_LIM }}</small>
                                @elseif (!$c->AIS_INT)
                                    <small>—</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <h2 class="seccion naranja"><i class="fas fa-notes-medical"></i>Internaciones</h2>
    <div class="card lista-card" style="overflow-x: auto;">
        @if ($internaciones->isEmpty())
            <div class="vacio-compacto"><div class="ico"><i class="fas fa-notes-medical"></i></div><p class="sub">No hay internaciones con esos criterios.</p></div>
        @else
            <table>
                <thead><tr><th>Código</th><th>Paciente</th><th>Médico</th><th>Ingreso</th><th>Alta</th><th>Motivo</th><th>Estado</th></tr></thead>
                <tbody>
                    @foreach ($internaciones as $i)
                        <tr>
                            <td><span class="codigo">{{ $i->COD_INT }}</span></td>
                            <td><div class="persona" data-ini="{{ $iniciales($i->NOM_PAC . ' ' . $i->APE_PAC) }}" style="{{ $estilo($i->NOM_PAC . $i->APE_PAC) }}"><strong>{{ $i->NOM_PAC }} {{ $i->APE_PAC }}</strong></div></td>
                            <td>{{ $i->TIT_EMP }} {{ $i->NOM_EMP }} {{ $i->APE_EMP }}</td>
                            <td><span class="con-icono"><i class="fas fa-right-to-bracket"></i>{{ \Carbon\Carbon::parse($i->FECING_INT)->format('d/m/Y H:i') }}</span></td>
                            <td>@if ($i->FECALT_INT)<span class="con-icono naranja"><i class="fas fa-right-from-bracket"></i>{{ \Carbon\Carbon::parse($i->FECALT_INT)->format('d/m/Y H:i') }}</span>@else—@endif</td>
                            <td>{{ $i->MOT_INT }}</td>
                            <td><span class="badge estado-{{ $slug($i->EST_INT) }}">{{ $i->EST_INT }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
