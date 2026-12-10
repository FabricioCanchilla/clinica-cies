@extends('layouts.admin')

@section('titulo', 'Reporte por paciente')

@section('contenido')
    @php
        // Solo presentación: avatar con iniciales y tono
        $tonos = [['#2F5A40','#E3EFE7'],['#8A4A1D','#FBEFE5'],['#1E6E64','#E1F3F0'],['#7A5A12','#FBF3E0'],['#4B6A2C','#EEF4E6'],['#7F3F1A','#F6E6DC']];
        $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
        $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
    @endphp
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-file-medical"></i></div>
        <div class="enc-txt">
            <h1>Reporte por paciente</h1>
            <p class="sub">
                Todo lo que el paciente hizo en la clínica: citas, consultas, recetas, exámenes, pagos e internaciones.
                @if (auth()->user()->COD_ROL === 'ROL003') Se muestran solo sus pacientes. @endif
            </p>
        </div>
    </div>

    <form method="GET" class="barra buscador">
        <div class="campo-buscar"><i class="fas fa-magnifying-glass"></i><input type="text" name="q" value="{{ $q }}" placeholder="CI, código o nombre del paciente" autofocus></div>
        <button class="btn principal buscar"><i class="fas fa-search"></i> Buscar</button>
        @if ($q !== '')<a class="btn" href="{{ url()->current() }}">Limpiar</a>@endif
    </form>

    <div class="card tabla lista-card">
        <table>
            <thead><tr><th>Paciente</th><th>CI</th><th>Edad</th><th class="derecha">Visitas atendidas</th><th>Última visita</th><th></th></tr></thead>
            <tbody>
                @forelse ($pacientes as $p)
                    <tr>
                        <td><div class="persona" data-ini="{{ $iniciales($p->NOM_PAC . ' ' . $p->APE_PAC) }}" style="{{ $estilo($p->NOM_PAC . $p->APE_PAC) }}"><div class="datos"><strong>{{ $p->NOM_PAC }} {{ $p->APE_PAC }}</strong><br><small>{{ $p->COD_PAC }}</small></div></div></td>
                        <td><span class="codigo">{{ $p->CI_PAC }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($p->FECNAC_PAC)->age }} años</td>
                        <td class="derecha"><strong style="color: var(--cies-prof);">{{ $p->VISITAS }}</strong></td>
                        <td>{{ $p->ULTIMA ? \Carbon\Carbon::parse($p->ULTIMA)->format('d/m/Y') : '—' }}</td>
                        <td class="acciones">
                            <a class="btn sm principal" href="{{ route('reportes.paciente', $p->COD_PAC) }}"><i class="fas fa-file-medical"></i> Ver reporte</a>
                            <a class="btn sm doc-pdf" href="{{ route('reportes.paciente.pdf', $p->COD_PAC) }}" target="_blank"><i class="fas fa-file-pdf"></i> PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="ts-vacio"><i class="fas fa-user-slash"></i>No se encontraron pacientes.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
