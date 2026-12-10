@extends('layouts.admin')

@section('titulo', 'Pacientes')

@section('contenido')
    @php
        // Solo presentación: avatar con iniciales y tono
        $tonos = [['#2F5A40','#E3EFE7'],['#8A4A1D','#FBEFE5'],['#1E6E64','#E1F3F0'],['#7A5A12','#FBF3E0'],['#4B6A2C','#EEF4E6'],['#7F3F1A','#F6E6DC']];
        $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
        $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
    @endphp
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-users"></i></div>
        <div class="enc-txt">
            <h1>Pacientes</h1>
            <p class="sub">RF036 / RN07: busca siempre por CI antes de crear una ficha nueva.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('recepcion.pacientes') }}" class="barra buscador" style="display:flex; gap:10px; margin-bottom: 20px;">
        <div class="campo-buscar"><i class="fas fa-magnifying-glass"></i><input type="text" name="q" value="{{ $q }}" placeholder="CI, código de paciente o nombre" autofocus style="flex:1;"></div>
        <button type="submit" class="btn principal buscar"><i class="fas fa-search"></i> Buscar</button>
    </form>

    @if ($buscado)
        <div class="card tarjeta-seccion" style="overflow-x: auto;">
            <div class="ts-cab"><h2><i class="fas fa-users"></i> Resultados de la búsqueda</h2></div>
            <div class="ts-cuerpo">
            @if ($pacientes->isEmpty())
                <div class="ts-vacio"><i class="fas fa-user-slash"></i>No se encontró ningún paciente con «{{ $q }}».
                <a href="{{ route('recepcion.pacientes.crear', ['ci' => preg_match('/^[0-9]{5,10}$/', $q) ? $q : null]) }}" class="btn principal">
                    <i class="fas fa-user-plus"></i> Registrar paciente nuevo
                </a>
                </div>
            @else
                <table>
                    <thead><tr><th>Código</th><th>CI</th><th>Nombre</th><th>Teléfono</th><th>Cuenta</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($pacientes as $p)
                            <tr>
                                <td><span class="codigo">{{ $p->COD_PAC }}</span></td>
                                <td><span class="codigo">{{ $p->CI_PAC }}</span></td>
                                <td><div class="persona" data-ini="{{ $iniciales($p->NOM_PAC . ' ' . $p->APE_PAC) }}" style="{{ $estilo($p->NOM_PAC . $p->APE_PAC) }}"><strong>{{ $p->NOM_PAC }} {{ $p->APE_PAC }}</strong></div></td>
                                <td><span class="con-icono"><i class="fas fa-phone"></i>{{ $p->TEL_PAC }}</span></td>
                                <td>@if ($p->USR_USR)<span class="usuario-chip">{{ $p->USR_USR . ' (' . $p->EST_USR . ')' }}</span>@else<span class="badge media">Sin cuenta</span>@endif</td>
                                <td><a href="{{ route('recepcion.paciente', $p->COD_PAC) }}" class="btn sm principal"><i class="fas fa-id-card"></i> Ver ficha</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
            </div>
        </div>
    @else
        <div class="card tarjeta-seccion"><div class="ts-cuerpo"><div class="ts-vacio"><i class="fas fa-id-card"></i>Escribe un CI para comprobar si el paciente ya tiene ficha.</div></div></div>
    @endif
@endsection
