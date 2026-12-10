@extends('layouts.admin')

@section('titulo', 'Caja')

@php $bs = fn ($n) => 'Bs ' . number_format((float) $n, 2, '.', ','); @endphp
@php
    // Solo presentación: tono de color fijo por texto e iniciales
    $tonos = [['#2F5A40', '#E3EFE7'], ['#8A4A1D', '#FBEFE5'], ['#1E6E64', '#E1F3F0'], ['#7A5A12', '#FBF3E0'], ['#34507A', '#E6EDF7'], ['#7A3956', '#F6E7EE']];
    $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
    $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
    $slug = fn ($texto) => \Illuminate\Support\Str::slug((string) $texto);
@endphp


@section('contenido')
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-cash-register"></i></div>
        <div class="enc-txt">
            <h1>Caja</h1>
            <p class="sub">Supervisión de aperturas, cierres y diferencias (RN26) y comprobantes emitidos hoy (solo lectura).</p>
        </div>
    </div>

    <h2 class="seccion"><i class="fas fa-vault"></i>Cajas <span class="cuenta">{{ $cajas->count() }}</span></h2>
    <div class="card lista-card" style="overflow-x: auto; margin-bottom: 28px;">
        @if ($cajas->isEmpty())
            <div class="vacio-compacto"><div class="ico"><i class="fas fa-vault"></i></div><p class="sub">Todavía no se abrió ninguna caja.</p></div>
        @else
            <table class="tabla-compacta">
                <thead><tr><th>Caja</th><th>Cajero</th><th>Apertura</th><th>Cierre</th><th class="derecha">Cobrado</th><th class="derecha">Esperado en efectivo</th><th class="derecha">Contado</th><th class="derecha">Diferencia</th><th>Estado</th></tr></thead>
                <tbody>
                    @foreach ($cajas as $k)
                        <tr>
                            <td><span class="codigo">{{ $k->COD_CAJ }}</span></td>
                            <td><strong style="font-weight: 600; white-space: nowrap;">{{ $k->NOM_EMP }} {{ $k->APE_EMP }}</strong></td>
                            <td class="nowrap">{{ \Carbon\Carbon::parse($k->FECAPE_CAJ)->format('d/m/Y H:i') }}<br><small>{{ $bs($k->MONAPE_CAJ) }}</small></td>
                            <td class="nowrap">{{ $k->FECCIE_CAJ ? \Carbon\Carbon::parse($k->FECCIE_CAJ)->format('d/m/Y H:i') : '—' }}</td>
                            <td class="derecha"><span class="monto">{{ $bs($k->TOTAL) }}</span>@if ($k->ANULADOS)<br><small class="anulados"><i class="fas fa-circle-xmark"></i>{{ $k->ANULADOS }} anulado(s)</small>@endif</td>
                            <td class="derecha"><span class="monto">{{ $bs($k->ESPERADO) }}</span></td>
                            <td class="derecha">@if ($k->MONCIE_CAJ !== null)<span class="monto">{{ $bs($k->MONCIE_CAJ) }}</span>@else—@endif</td>
                            <td class="derecha">
                                @if ($k->DIFERENCIA === null)
                                    —
                                @else
                                    @php $cuadra = abs($k->DIFERENCIA) < 0.005; @endphp
                                    <span class="dif {{ $cuadra ? 'ok' : 'mal' }}"><i class="fas {{ $cuadra ? 'fa-check' : 'fa-triangle-exclamation' }}"></i>{{ $bs($k->DIFERENCIA) }}</span>
                                @endif
                            </td>
                            <td><span class="badge estado-{{ $slug($k->EST_CAJ) }}">{{ $k->EST_CAJ }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <h2 class="seccion naranja"><i class="fas fa-receipt"></i>Comprobantes de hoy <span class="cuenta">{{ $comprobantes->count() }}</span></h2>
    <div class="card lista-card" style="overflow-x: auto;">
        @if ($comprobantes->isEmpty())
            <div class="vacio-compacto"><div class="ico"><i class="fas fa-receipt"></i></div><p class="sub">No se emitieron comprobantes hoy.</p></div>
        @else
            <table>
                <thead><tr><th>N.º</th><th>Hora</th><th>Paciente</th><th>Cita</th><th>Origen</th><th class="derecha">Monto</th><th>Estado</th></tr></thead>
                <tbody>
                    @foreach ($comprobantes as $c)
                        <tr>
                            <td><span class="codigo">{{ $c->NRO_COM }}</span></td>
                            <td><span class="con-icono"><i class="fas fa-clock"></i>{{ \Carbon\Carbon::parse($c->FEC_COM)->format('H:i') }}</span></td>
                            <td><div class="persona" data-ini="{{ $iniciales($c->NOM_PAC . ' ' . $c->APE_PAC) }}" style="{{ $estilo($c->NOM_PAC . $c->APE_PAC) }}"><strong>{{ $c->NOM_PAC }} {{ $c->APE_PAC }}</strong></div></td>
                            <td>{{ $c->COD_CIT }}</td>
                            <td><span class="etq" style="{{ $c->COD_CAJ ? '--c:#8A4A1D;--cb:#FBEFE5' : '--c:#34507A;--cb:#E6EDF7' }}">{{ $c->COD_CAJ ? 'Caja ' . $c->COD_CAJ : 'Anticipo en línea' }}</span></td>
                            <td class="derecha"><span class="monto">{{ $bs($c->MONTO_COM) }}</span></td>
                            <td><span class="badge estado-{{ $slug($c->EST_COM) }}">{{ $c->EST_COM }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
