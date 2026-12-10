@extends('layouts.admin')

@section('titulo', 'Empleados')

@php
    // Solo presentación: tono de color fijo por texto e iniciales
    $tonos = [['#2F5A40', '#E3EFE7'], ['#8A4A1D', '#FBEFE5'], ['#1E6E64', '#E1F3F0'], ['#7A5A12', '#FBF3E0'], ['#34507A', '#E6EDF7'], ['#7A3956', '#F6E7EE']];
    $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
    $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
@endphp


@section('contenido')
    <div class="encabezado-pagina naranja">
        <div class="enc-ico"><i class="fas fa-id-badge"></i></div>
        <div class="enc-txt">
            <h1>Empleados</h1>
            <p class="sub">Personal de la clínica. Cada empleado puede tener una cuenta de acceso.</p>
        </div>
        <a href="{{ route('admin.empleados.crear') }}" class="btn principal"><i class="fas fa-user-plus"></i> Nuevo empleado</a>
    </div>

    <form method="GET" action="{{ route('admin.empleados') }}" class="barra buscador">
        <div class="campo-buscar"><i class="fas fa-magnifying-glass"></i><input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar por nombre o CI"></div>
        <select name="cargo">
            <option value="">Todos los cargos</option>
            @foreach ($cargos as $c)
                <option value="{{ $c->COD_CAR }}" @selected($cargo === $c->COD_CAR)>{{ $c->DES_CAR }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn buscar"><i class="fas fa-filter"></i> Filtrar</button>
        @if ($buscar !== '' || $cargo !== '')
            <a href="{{ route('admin.empleados') }}" class="btn">Limpiar</a>
        @endif
    </form>

    <div class="card lista-card" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>CI</th>
                    <th>Cargo</th>
                    <th>Turno</th>
                    <th>Usuario</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($empleados as $e)
                    <tr>
                        <td><span class="codigo">{{ $e->COD_EMP }}</span></td>
                        <td>
                            <div class="persona" data-ini="{{ $iniciales($e->NOM_EMP . ' ' . $e->APE_EMP) }}" style="{{ $estilo($e->NOM_EMP . $e->APE_EMP) }}">
                                <div class="datos">
                                    <strong>{{ $e->NOM_EMP }} {{ $e->APE_EMP }}</strong>
                                    @if ($e->DES_ESP)
                                        <div>{{ $e->DES_ESP }} · Mat. {{ $e->MAT_EMP }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $e->CI_EMP }}</td>
                        <td><span class="etq" style="{{ $estilo($e->DES_CAR) }}">{{ $e->DES_CAR }}</span></td>
                        <td>
                            @php $turnoIco = ['Mañana' => 'fa-sun', 'Tarde' => 'fa-cloud-sun', 'Noche' => 'fa-moon'][$e->TURNO_EMP] ?? 'fa-clock'; @endphp
                            <span class="con-icono {{ $e->TURNO_EMP === 'Noche' ? '' : 'naranja' }}"><i class="fas {{ $turnoIco }}"></i>{{ $e->TURNO_EMP }}</span>
                        </td>
                        <td>
                            @if ($e->USR_USR)
                                <span class="usuario-chip">{{ $e->USR_USR }}</span>
                            @else
                                <span class="badge media">Sin usuario</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.empleados.editar', $e->COD_EMP) }}" class="btn sm editar"><i class="fas fa-pen"></i> Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No se encontraron empleados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection