@extends('layouts.admin')

@section('titulo', 'Despacho de receta')

@php
    $claseEstado = ['Activa' => 'media', 'Completada' => 'activo', 'Anulada' => 'inactivo'];
@endphp

@push('head')
<style>
    /* ===== Farmacia · Despacho de receta: presentación ===== */
    .fm-filtros { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; background: #fff; border: 1px solid var(--borde); border-radius: 16px; padding: 14px 16px; box-shadow: var(--sombra); margin-bottom: 20px; }
    .fm-filtros .campo-buscar { position: relative; flex: 1 1 340px; max-width: 520px; }
    .fm-filtros .campo-buscar i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--suave); font-size: 13px; pointer-events: none; }
    .fm-filtros input, .fm-filtros select { height: 42px; margin: 0; padding: 0 12px; border: 1.5px solid var(--borde-input); border-radius: 10px; font: inherit; font-size: 14px; background: #fff; }
    .fm-filtros .campo-buscar input { width: 100%; padding-left: 36px; }
    .fm-filtros input:focus, .fm-filtros select:focus { outline: none; border-color: var(--cies); box-shadow: 0 0 0 3px var(--foco); }
    .fm-tabla td { vertical-align: middle; }
    .fm-tabla .badge.media { background: #fbefe5; color: #8a4a1d; border: 1px solid #f1d3bd; }
    .fm-tabla .badge.activo { background: #e6f1ea; color: #2f5a40; border: 1px solid #c9dfd0; }
    .fm-tabla .badge.critica { background: #f6e6dc; color: #7f3f1a; border: 1px solid #e8c8b3; }
    .fm-tabla .badge.inactivo { background: #eef1ef; color: #5f6b65; border: 1px solid #dde3df; }
    .fm-tabla .badge.bloqueado { background: #eef1ef; color: #5f6b65; border: 1px solid #dde3df; }
    .fm-tabla thead th { background: #f3f7f4; color: var(--cies-prof); }
    .fm-resumen .estado-tarjeta .num { color: var(--titulo) !important; }
    .fm-num { font-variant-numeric: tabular-nums; font-weight: 600; color: var(--titulo); }
    .encabezado-pagina h1 .badge { vertical-align: middle; margin-left: 8px; font-size: 12px; }
    .encabezado-pagina h1 .badge.media { background: #fbefe5; color: #8a4a1d; border: 1px solid #f1d3bd; }
    .encabezado-pagina h1 .badge.activo { background: #e6f1ea; color: #2f5a40; border: 1px solid #c9dfd0; }
    .encabezado-pagina h1 .badge.inactivo { background: #eef1ef; color: #5f6b65; border: 1px solid #dde3df; }
    .dp-tabla input[type=number] { height: 40px; border: 1.5px solid var(--borde-input) !important; border-radius: 10px !important; font-weight: 700; font-variant-numeric: tabular-nums; text-align: center; }
    .dp-tabla input[type=number]:focus { outline: none; border-color: var(--cies) !important; box-shadow: 0 0 0 3px var(--foco); }
    .dp-nota { display: flex; gap: 12px; align-items: flex-start; background: #f6f9f7; border: 1px solid var(--cies-borde); border-radius: 12px; padding: 14px 16px; margin: 0 0 18px !important; color: var(--texto); }
    .dp-nota::before { content: "\f05a"; font-family: 'Font Awesome 6 Free'; font-weight: 900; color: var(--cies-dark); font-size: 16px; margin-top: 1px; }
</style>
@endpush

@section('contenido')
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-prescription-bottle-medical"></i></div>
        <div class="enc-txt">
    <h1>Receta {{ $receta->COD_REC }}
        <span class="badge {{ $claseEstado[$receta->EST_REC] ?? '' }}">{{ $receta->EST_REC }}</span>
    </h1>
    <p class="sub">
        {{ $receta->NOM_PAC }} {{ $receta->APE_PAC }} · CI {{ $receta->CI_PAC }} ·
        Médico: {{ $receta->NOM_EMP }} {{ $receta->APE_EMP }} · Emitida {{ $receta->FEC_REC }}
        @if ($receta->OBS_REC) · Obs.: {{ $receta->OBS_REC }} @endif
    </p>
        </div>
    </div>

    <div class="card tarjeta-seccion" style="overflow-x: auto; margin-bottom: 16px;">
        <div class="ts-cuerpo">
        <table class="fm-tabla dp-tabla">
            <thead>
                <tr>
                    <th>Medicamento</th>
                    <th>Indicación</th>
                    <th>Requeridas</th>
                    <th>Entregadas</th>
                    <th>Pendientes</th>
                    <th>Stock vigente</th>
                    <th>Despachar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $i)
                    <tr>
                        <td><strong>{{ $i->DES_MED }}</strong></td>
                        <td>
                            {{ $i->DOS_DRE }} · {{ $i->DES_VIA }}
                            <div style="color: var(--suave); font-size: 12px;">cada {{ $i->FRE_DRE }} h por {{ $i->DUR_DRE }} días</div>
                        </td>
                        <td><span class="fm-num">{{ $i->requeridas }}</span></td>
                        <td><span class="fm-num">{{ (int) $i->CANENT_DRE }}</span></td>
                        <td>
                            @if ($i->pendientes === 0)
                                <span class="badge activo">Completo</span>
                            @else
                                {{ $i->pendientes }}
                            @endif
                        </td>
                        <td>
                            @if ($i->stock === 0)
                                <span class="badge critica">Sin stock</span>
                            @else
                                {{ $i->stock }}
                            @endif
                        </td>
                        <td style="white-space: nowrap;">
                            @if ($receta->EST_REC === 'Activa' && $i->pendientes > 0 && $i->stock > 0)
                                <form method="POST" action="{{ route('farmacia.despachar', [$receta->COD_REC, $i->COD_DRE]) }}"
                                      style="display: inline-flex; gap: 8px; align-items: center;">
                                    @csrf
                                    <input type="number" name="cantidad" min="1" max="{{ $i->pendientes }}"
                                           value="{{ min($i->pendientes, $i->stock) }}"
                                           style="width: 90px; padding: 7px 10px; border: 1px solid var(--borde-input); border-radius: 8px;">
                                    <button type="submit" class="btn principal"><i class="fas fa-hand-holding-medical"></i> Entregar</button>
                                </form>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>

    <p class="sub dp-nota">Unidades requeridas = (24 ÷ frecuencia en horas) × días. El stock se descuenta del lote que vence primero (PEPS); los lotes vencidos no se usan.</p>
    <a href="{{ route('farmacia.dashboard') }}" class="btn">← Volver a recetas</a>
@endsection