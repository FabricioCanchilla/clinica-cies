@extends('layouts.admin')

@section('titulo', 'Usuarios')

@php
    // Solo presentación: tono de color fijo por texto e iniciales
    $tonos = [['#2F5A40', '#E3EFE7'], ['#8A4A1D', '#FBEFE5'], ['#1E6E64', '#E1F3F0'], ['#7A5A12', '#FBF3E0'], ['#34507A', '#E6EDF7'], ['#7A3956', '#F6E7EE']];
    $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
    $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
@endphp


@section('contenido')
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-users"></i></div>
        <div class="enc-txt">
            <h1>Usuarios</h1>
            <p class="sub">Cuentas de acceso del personal y de los pacientes.</p>
        </div>
        <a href="{{ route('admin.usuarios.crear') }}" class="btn principal"><i class="fas fa-user-plus"></i> Nuevo usuario</a>
    </div>

    <form method="GET" action="{{ route('admin.usuarios') }}" class="barra buscador">
        <div class="campo-buscar"><i class="fas fa-magnifying-glass"></i><input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar por usuario o nombre"></div>
        <button type="submit" class="btn buscar"><i class="fas fa-magnifying-glass"></i> Buscar</button>
        @if ($buscar !== '')
            <a href="{{ route('admin.usuarios') }}" class="btn">Limpiar</a>
        @endif
    </form>

    <div class="card lista-card" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Persona</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Intentos fallidos</th>
                    <th>Último acceso</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($usuarios as $u)
                    <tr>
                        <td><div class="persona" data-ini="{{ $iniciales($u->PERSONA ?? $u->USR_USR) }}" style="{{ $estilo($u->PERSONA ?? $u->USR_USR) }}"><strong>{{ $u->USR_USR }}</strong></div></td>
                        <td>{{ $u->PERSONA ?? '—' }}</td>
                        <td><span class="etq" style="{{ $estilo($u->DES_ROL) }}">{{ $u->DES_ROL }}</span></td>
                        <td><span class="badge {{ strtolower($u->EST_USR) }}">{{ $u->EST_USR }}</span></td>
                        <td><span class="intentos {{ $u->INTFAL_USR >= 3 ? 'critico' : ($u->INTFAL_USR > 0 ? 'alerta' : '') }}">{{ $u->INTFAL_USR }}</span></td>
                        <td>@if ($u->FECULT_USR)<span class="con-icono"><i class="fas fa-clock"></i>{{ \Carbon\Carbon::parse($u->FECULT_USR)->format('d/m/Y H:i') }}</span>@else<span class="con-icono tenue"><i class="fas fa-minus"></i>Nunca</span>@endif</td>
                        <td>
                            <div class="acciones-fila">
                                <a href="{{ route('admin.usuarios.editar', $u->COD_USR) }}" class="btn editar"><i class="fas fa-pen"></i> Editar</a>

                                @if ($u->COD_USR === auth()->user()->COD_USR)
                                    <span class="tu-cuenta">Tu cuenta</span>
                                @elseif ($u->EST_USR === 'Activo')
                                    <form method="POST" action="{{ route('admin.usuarios.estado', $u->COD_USR) }}"
                                          onsubmit="return confirm('¿Bloquear a {{ $u->USR_USR }}?')">
                                        @csrf
                                        <input type="hidden" name="accion" value="bloquear">
                                        <button type="submit" class="btn peligro"><i class="fas fa-lock"></i> Bloquear</button>
                                    </form>
                                @elseif ($u->EST_USR === 'Bloqueado')
                                    <form method="POST" action="{{ route('admin.usuarios.estado', $u->COD_USR) }}">
                                        @csrf
                                        <input type="hidden" name="accion" value="desbloquear">
                                        <button type="submit" class="btn"><i class="fas fa-lock-open"></i> Desbloquear</button>
                                    </form>
                                @endif
                                                                @if ($u->COD_USR !== auth()->user()->COD_USR && $u->EST_USR !== 'Inactivo')
                                    <form method="POST" action="{{ route('admin.usuarios.reset', $u->COD_USR) }}"
                                          onsubmit="return confirm('¿Restablecer la clave de {{ $u->USR_USR }}?')">
                                        @csrf
                                        <button type="submit" class="btn clave" title="Restablecer clave" aria-label="Restablecer clave"><i class="fas fa-key"></i></button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No se encontraron usuarios.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection