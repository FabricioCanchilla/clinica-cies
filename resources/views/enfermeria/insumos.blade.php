@extends('layouts.admin')

@section('titulo', 'Insumos de familiares')

@push('head')
<style>
    /* ===== Insumos de familiares: presentación ===== */
    .in-filtros { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; background: #fff; border: 1px solid var(--borde); border-radius: 16px; padding: 14px 16px; box-shadow: var(--sombra); margin-bottom: 20px; }
    .in-filtros .campo-buscar { position: relative; flex: 1 1 340px; }
    .in-filtros .campo-buscar i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--suave); font-size: 13px; pointer-events: none; }
    .in-filtros input, .in-filtros select { height: 42px; margin: 0; padding: 0 12px; border: 1.5px solid var(--borde-input); border-radius: 10px; font: inherit; font-size: 14px; background: #fff; }
    .in-filtros .campo-buscar input { width: 100%; padding-left: 36px; }
    .in-filtros input:focus, .in-filtros select:focus { outline: none; border-color: var(--cies); box-shadow: 0 0 0 3px var(--foco); }
    .in-filtros .sep { flex: 1 0 0; }
    .in-tabla td { vertical-align: middle; }
    .in-tabla .badge.media { background: #fbf3e0; color: #7a5a12; border: 1px solid #efd9a6; }
    .in-tabla .badge.activo { background: #e3f1e8; color: #25603d; border: 1px solid #c3dfcc; }
    .in-tabla .badge.critica { background: #fdeceb; color: #a3302b; border: 1px solid #f4c2c2; }
    .in-tabla td .btn { margin: 2px 4px 2px 0; }
</style>
@endpush

@php
    $claseEstado = ['Pendiente de verificación' => 'media', 'Verificado' => 'activo', 'Rechazado' => 'critica'];
@endphp

@section('contenido')
    <div class="encabezado-pagina naranja">
        <div class="enc-ico"><i class="fas fa-hand-holding-medical"></i></div>
        <div class="enc-txt">
    <h1>Insumos entregados por familiares</h1>
    <p class="sub">RF031 y RF032: el insumo se cierra solo con la firma del familiar, el código OTP y el comprobante de entrega (RN36).</p>
        </div>
    </div>

    <form method="GET" action="{{ route('enfermeria.dashboard') }}" class="in-filtros">
        <div class="campo-buscar"><i class="fas fa-magnifying-glass"></i><input type="text" name="buscar" value="{{ $buscar }}" placeholder="Código, CI o apellido del paciente, CI del familiar"></div>
        <select name="estado">
            <option value="">Todos los estados</option>
            @foreach ($estados as $e)
                <option value="{{ $e }}" @selected($estado === $e)>{{ $e }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn"><i class="fas fa-filter"></i> Filtrar</button>
        @if ($buscar !== '' || $estado !== '')
            <a href="{{ route('enfermeria.dashboard') }}" class="btn"><i class="fas fa-xmark"></i> Limpiar</a>
        @endif
        <span class="sep"></span>
        <a href="{{ route('enfermeria.insumos.crear') }}" class="btn principal"><i class="fas fa-plus"></i> Registrar insumo</a>
    </form>

    <div class="card tarjeta-seccion naranja" style="overflow-x: auto;">
        <div class="ts-cuerpo">
        <table class="in-tabla">
            <thead>
                <tr><th>Insumo</th><th>Paciente</th><th>Medicamento</th><th>Lote / vence</th><th>Entregó</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse ($insumos as $i)
                    <tr>
                        <td><span class="codigo">{{ $i->COD_INS }}</span> <div style="color: var(--suave); font-size: 12px;">{{ \Carbon\Carbon::parse($i->FEC_INS)->format('d/m/Y H:i') }}</div></td>
                        <td><strong>{{ $i->NOM_PAC }} {{ $i->APE_PAC }}</strong> <div style="color: var(--suave); font-size: 12px;">CI {{ $i->CI_PAC }}</div></td>
                        <td>{{ $i->DES_MED }} <div style="color: var(--suave); font-size: 12px;">{{ $i->DOS_INS }} · {{ $i->CAN_INS }} u.</div></td>
                        <td>{{ $i->LOT_INS }} <div style="color: var(--suave); font-size: 12px;">{{ \Carbon\Carbon::parse($i->FECVEN_INS)->format('d/m/Y') }}</div></td>
                        <td>{{ $i->NOM_ENT }} {{ $i->APE_ENT }} <div style="color: var(--suave); font-size: 12px;">CI {{ $i->CI_ENT }}</div></td>
                        <td><span class="badge {{ $claseEstado[$i->EST_INS] ?? '' }}">{{ $i->EST_INS }}</span></td>
                        <td>
                            @if ($i->EST_INS === 'Pendiente de verificación')
                                <a href="{{ route('enfermeria.insumos.verificar', $i->COD_INS) }}" class="btn principal"><i class="fas fa-signature"></i> Firma y OTP</a>
                            @elseif ($i->EST_INS === 'Verificado')
                                @if ($i->NRO_CEN)
                                    <a href="{{ route('enfermeria.insumos.pdf', $i->NRO_CEN) }}" target="_blank" class="btn sm doc-pdf"><i class="fas fa-file-pdf"></i> {{ $i->NRO_CEN }}</a>
                                @else
                                    <form method="POST" action="{{ route('enfermeria.insumos.comprobante', $i->COD_INS) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn principal">Reintentar comprobante</button>
                                    </form>
                                @endif
                                <a href="{{ route('enfermeria.insumos.firma', $i->COD_INS) }}" target="_blank" class="btn sm"><i class="fas fa-pen-nib"></i> Firma</a>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="ts-vacio"><i class="fas fa-box-open"></i>No hay insumos con esos filtros.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
@endsection
