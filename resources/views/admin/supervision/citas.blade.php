@extends('layouts.admin')

@section('titulo', 'Citas')

@php
    // Solo presentación: tono de color fijo por texto e iniciales
    $tonos = [['#2F5A40', '#E3EFE7'], ['#8A4A1D', '#FBEFE5'], ['#1E6E64', '#E1F3F0'], ['#7A5A12', '#FBF3E0'], ['#34507A', '#E6EDF7'], ['#7A3956', '#F6E7EE']];
    $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
    $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
    $slug = fn ($texto) => \Illuminate\Support\Str::slug((string) $texto);
@endphp

@section('contenido')
    <div class="encabezado-pagina naranja">
        <div class="enc-ico"><i class="fas fa-calendar-check"></i></div>
        <div class="enc-txt">
            <h1>Citas</h1>
            <p class="sub">Supervisión de la agenda de la clínica (solo lectura). Las cancelaciones y reprogramaciones las gestiona recepción.</p>
        </div>
    </div>

    <form method="GET" class="barra buscador filtro-supervision">
        <label class="campo"><span>Desde</span><input type="date" name="desde" value="{{ $filtro['desde'] }}"></label>
        <label class="campo"><span>Hasta</span><input type="date" name="hasta" value="{{ $filtro['hasta'] }}"></label>
        <label class="campo"><span>Estado</span>
        <select name="estado">
            <option value="">Todos los estados</option>
            @foreach ($estados as $e)
                <option value="{{ $e }}" @selected($filtro['estado'] === $e)>{{ $e }}</option>
            @endforeach
        </select>
        </label>
        <label class="campo ancho"><span>Médico</span>
        <select name="medico">
            <option value="">Todos los médicos</option>
            @foreach ($medicos as $m)
                <option value="{{ $m->COD_EMP }}" @selected($filtro['medico'] === $m->COD_EMP)>{{ $m->TIT_EMP }} {{ $m->NOM_EMP }} {{ $m->APE_EMP }}</option>
            @endforeach
        </select>
        </label>
        <button type="submit" class="btn buscar"><i class="fas fa-filter"></i> Filtrar</button>
    </form>

    @php
        // Ícono y color de cada estado (solo presentación)
        $estadoCfg = [
            'pendiente-de-pago' => ['fa-hourglass-half', '#a4661a', '#fbf0dc'], 'confirmada' => ['fa-circle-check', '#2f6b45', '#e3f1e8'],
            'en-espera' => ['fa-couch', '#5b4691', '#efeaf8'], 'en-consulta' => ['fa-stethoscope', '#1e6e64', '#e1f3f0'],
            'atendida' => ['fa-user-check', '#34507a', '#e6edf7'], 'cancelada' => ['fa-ban', '#b42323', '#fde8e8'],
            'expirada' => ['fa-clock-rotate-left', '#5f6b65', '#eef1f0'], 'no-asistio' => ['fa-user-xmark', '#7a3956', '#f6e7ee'],
        ];
    @endphp
    <div class="estados">
        @foreach ($estados as $e)
            @php $cfg = $estadoCfg[$slug($e)] ?? ['fa-calendar', '#3b6449', '#e3efe7']; $n = $porEstado[$e] ?? 0; @endphp
            <div class="estado-tarjeta {{ $n ? '' : 'cero' }}" style="--c:{{ $cfg[1] }};--cb:{{ $cfg[2] }}">
                <span class="ico"><i class="fas {{ $cfg[0] }}"></i></span>
                <div><div class="num">{{ $n }}</div><div class="lbl">{{ $e }}</div></div>
            </div>
        @endforeach
    </div>

    <div class="card lista-card" style="overflow-x: auto;">
        @if ($citas->isEmpty())
            <div class="vacio-compacto"><div class="ico"><i class="fas fa-calendar-xmark"></i></div><p class="sub">No hay citas con esos filtros.</p></div>
        @else
            <table>
                <thead><tr><th>Cita</th><th>Fecha</th><th>Paciente</th><th>Médico</th><th>Servicio</th><th>Estado</th></tr></thead>
                <tbody>
                    @foreach ($citas as $c)
                        <tr>
                            <td><span class="codigo">{{ $c->COD_CIT }}</span></td>
                            <td><span class="con-icono"><i class="fas fa-calendar-day"></i>{{ \Carbon\Carbon::parse($c->FEC_CIT)->format('d/m/Y') }} {{ substr($c->HOR_CIT, 0, 5) }}</span></td>
                            <td><div class="persona" data-ini="{{ $iniciales($c->NOM_PAC . ' ' . $c->APE_PAC) }}" style="{{ $estilo($c->NOM_PAC . $c->APE_PAC) }}"><div class="datos"><strong>{{ $c->NOM_PAC }} {{ $c->APE_PAC }}</strong><br><small>{{ $c->COD_PAC }}</small></div></div></td>
                            <td>{{ $c->TIT_EMP }} {{ $c->NOM_EMP }} {{ $c->APE_EMP }}</td>
                            <td>{{ $c->NOM_SRV }}</td>
                            <td><span class="badge estado-{{ $slug($c->EST_CIT) }}">{{ $c->EST_CIT }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
