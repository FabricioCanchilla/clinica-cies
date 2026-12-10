@extends('layouts.admin')

@section('titulo', 'Pacientes')

@php
    // Solo presentación: tono de color fijo por texto e iniciales
    $tonos = [['#2F5A40', '#E3EFE7'], ['#8A4A1D', '#FBEFE5'], ['#1E6E64', '#E1F3F0'], ['#7A5A12', '#FBF3E0'], ['#34507A', '#E6EDF7'], ['#7A3956', '#F6E7EE']];
    $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
    $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
@endphp


@section('contenido')

    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-user-injured"></i></div>
        <div class="enc-txt">
            <h1>Pacientes</h1>
            <p class="sub">Gestión y consulta de pacientes registrados en la Clínica CIES.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.pacientes') }}" class="barra buscador">
        <div class="campo-buscar">
            <i class="fas fa-magnifying-glass"></i>
            <input
                type="text"
                name="buscar"
                value="{{ $buscar }}"
                placeholder="Buscar por CI, código, nombre o apellido"
            >
        </div>

        <button type="submit" class="btn buscar"><i class="fas fa-magnifying-glass"></i> Buscar</button>

        @if ($buscar !== '')
            <a href="{{ route('admin.pacientes') }}" class="btn">Limpiar</a>
        @endif
    </form>

    <div class="card lista-card" style="overflow-x: auto;">

        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>CI</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Sexo</th>
                    <th>Fecha de nacimiento</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($pacientes as $p)

                    <tr>
                        <td><span class="codigo">{{ $p->COD_PAC }}</span></td>
                        <td>{{ $p->CI_PAC }}</td>
                        <td><div class="persona" data-ini="{{ $iniciales($p->NOM_PAC . ' ' . $p->APE_PAC) }}" style="{{ $estilo($p->NOM_PAC . $p->APE_PAC) }}"><strong>{{ $p->NOM_PAC }}</strong></div></td>
                        <td class="nowrap">{{ $p->APE_PAC }}</td>
                        <td><span class="sexo {{ strtolower((string) $p->SEX_PAC) }}">{{ $p->SEX_PAC }}</span></td>

                        <td>
                            @if ($p->FECNAC_PAC)
                                <span class="con-icono"><i class="fas fa-cake-candles"></i>{{ \Carbon\Carbon::parse($p->FECNAC_PAC)->format('d/m/Y') }}</span>
                            @else
                                —
                            @endif
                        </td>

                        <td>@if ($p->TEL_PAC)<span class="con-icono"><i class="fas fa-phone"></i>{{ $p->TEL_PAC }}</span>@endif</td>
                        <td>@if ($p->COR_PAC)<span class="con-icono azul"><i class="fas fa-envelope"></i>{{ $p->COR_PAC }}</span>@endif</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" style="text-align: center;">
                            No se encontraron pacientes registrados.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    <div style="margin-top: 18px;">
        {{ $pacientes->links() }}
    </div>

@endsection