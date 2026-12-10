@extends('layouts.admin')

@section('titulo', 'Historias clínicas')
@section('encabezado', 'Portal Médico · Historias clínicas')

@section('contenido')
    @php
        // Solo presentación: avatar con iniciales y tono
        $tonos = [['#2F5A40','#E3EFE7'],['#8A4A1D','#FBEFE5'],['#1E6E64','#E1F3F0'],['#7A5A12','#FBF3E0'],['#4B6A2C','#EEF4E6'],['#7F3F1A','#F6E6DC']];
        $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
        $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
    @endphp
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-folder-open"></i></div>
        <div class="enc-txt">
            <h1>Historias clínicas</h1>
            <p class="sub">RF017: expediente completo del paciente. Ves directo a tus pacientes (citas, internaciones o interconsultas a tu especialidad); a otros solo con acceso de emergencia auditado.</p>
        </div>
    </div>

    <form method="GET" class="barra buscador">
        <div class="campo-buscar"><i class="fas fa-magnifying-glass"></i><input name="q" value="{{ $q }}" placeholder="CI, código o nombre del paciente" autofocus></div>
        <button class="btn principal buscar"><i class="fas fa-search"></i> Buscar</button>
    </form>

    @if ($q !== '')
        <div class="card tarjeta-seccion">
            <div class="ts-cab"><h2><i class="fas fa-users"></i> Resultados de la búsqueda</h2></div>
            <div class="ts-cuerpo">
            @if ($pacientes->isEmpty())
                <div class="ts-vacio"><i class="fas fa-user-slash"></i> No hay pacientes con «{{ $q }}».</div>
            @else
                <table>
                    <thead><tr><th>Paciente</th><th>CI</th><th>Edad</th><th>Relación</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($pacientes as $p)
                        <tr>
                            <td><div class="persona" data-ini="{{ $iniciales($p->NOM_PAC . ' ' . $p->APE_PAC) }}" style="{{ $estilo($p->NOM_PAC . $p->APE_PAC) }}"><div class="datos"><strong>{{ $p->APE_PAC }}, {{ $p->NOM_PAC }}</strong> <small>{{ $p->COD_PAC }}</small></div></div></td>
                            <td><span class="codigo">{{ $p->CI_PAC }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($p->FECNAC_PAC)->age }} años</td>
                            <td>
                                @if ($p->TRATANTE)<span class="badge activo">Mi paciente</span>@else<span class="badge media">Sin relación</span>@endif
                            </td>
                            <td><a class="btn sm principal" href="{{ route('medico.historia', $p->COD_PAC) }}"><i class="fas fa-file-medical"></i> Abrir historia</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
            </div>
        </div>
    @endif
@endsection
