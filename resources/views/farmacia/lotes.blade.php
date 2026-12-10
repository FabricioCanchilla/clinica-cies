@extends('layouts.admin')

@section('titulo', 'Lotes y stock')

@php
    $claseLote = ['Vigente' => 'activo', 'Por vencer' => 'media', 'Vencido' => 'critica', 'Agotado' => 'inactivo'];
@endphp

@push('head')
<style>
    /* ===== Farmacia · Lotes y stock: presentación ===== */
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
    .fm-resumen { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
    .fm-resumen .estado-tarjeta .num { font-size: 28px; font-variant-numeric: tabular-nums; }
    .fm-med { display: inline-flex; align-items: center; gap: 10px; font-weight: 600; color: var(--titulo); }
    .fm-med::before { content: "\f484"; font-family: 'Font Awesome 6 Free'; font-weight: 900; font-size: 12px; width: 28px; height: 28px; border-radius: 8px; display: grid; place-items: center; background: var(--cies-bg); color: var(--cies-dark); flex-shrink: 0; }
    .fm-cero { color: var(--tenue); }
    .fm-form { max-width: 940px; }
    .fm-form .form-pie { margin-top: 6px; }
</style>
@endpush

@section('contenido')
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-boxes-stacked"></i></div>
        <div class="enc-txt">
    <h1>Lotes y stock</h1>
    <p class="sub">Existencias, entradas, bajas y alertas de vencimiento (PEPS: sale primero el lote que vence antes).</p>
        </div>
    </div>

    <div class="fm-resumen" data-vivo>
        <div class="estado-tarjeta" style="--c: #4C7D5F; --cb: #e6f1ea;"><div class="ico"><i class="fas fa-box"></i></div><div><div class="num" style="color:#4C7D5F;">{{ $contadores['vigentes'] }}</div><div class="lbl">Lotes vigentes</div></div></div>
        <div class="estado-tarjeta" style="--c: #CC783C; --cb: #fbefe5;"><div class="ico"><i class="fas fa-hourglass-half"></i></div><div><div class="num" style="color:#CC783C;">{{ $contadores['por_vencer'] }}</div><div class="lbl">Por vencer (≤ {{ $diasAlerta }} días)</div></div></div>
        <div class="estado-tarjeta" style="--c: #A65A2C; --cb: #f6e6dc;"><div class="ico"><i class="fas fa-calendar-xmark"></i></div><div><div class="num" style="color:#A65A2C;">{{ $contadores['vencidos'] }}</div><div class="lbl">Vencidos con stock</div></div></div>
    </div>

    <div class="card tarjeta-seccion" style="overflow-x: auto; margin-bottom: 28px;">
        <div class="ts-cab"><h2><i class="fas fa-pills"></i> Existencias por medicamento</h2></div>
        <div class="ts-cuerpo">
        <table class="fm-tabla">
            <thead><tr><th>Medicamento</th><th>Disponible (vigente)</th><th>Vencido con stock</th></tr></thead>
            <tbody>
                @foreach ($existencias as $e)
                    <tr>
                        <td><span class="fm-med">{{ $e->DES_MED }}</span></td>
                        <td><span class="fm-num {{ (int) $e->vigente === 0 ? 'fm-cero' : '' }}">{{ (int) $e->vigente }}</span></td>
                        <td>
                            @if ((int) $e->vencido > 0)
                                <span class="badge critica">{{ (int) $e->vencido }}</span>
                            @else
                                <span class="fm-cero">0</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>

    <div class="card formulario ancho con-secciones fm-form" style="margin-bottom: 28px;">
        <form method="POST" action="{{ route('farmacia.lotes.entrada') }}">
            @csrf
            <div class="seccion-form">
            <div class="seccion-tit"><span class="n"><i class="fas fa-plus"></i></span><h2 style="margin: 0; font-size: 15.5px;">Registrar entrada de lote</h2></div>
            <label for="cod_med">Medicamento</label>
            <select id="cod_med" name="cod_med" required>
                <option value="">Elige un medicamento</option>
                @foreach ($medicamentos as $m)
                    <option value="{{ $m->COD_MED }}" @selected(old('cod_med') === $m->COD_MED)>{{ $m->DES_MED }}</option>
                @endforeach
            </select>
            <div class="fila">
                <div>
                    <label for="nro_lot">N.º de lote</label>
                    <input id="nro_lot" type="text" name="nro_lot" maxlength="20" value="{{ old('nro_lot') }}" required>
                </div>
                <div>
                    <label for="cantidad">Cantidad (unidades)</label>
                    <input id="cantidad" type="number" name="cantidad" min="1" value="{{ old('cantidad') }}" required>
                </div>
            </div>
            <label for="fecven">Fecha de vencimiento</label>
            <input id="fecven" type="date" name="fecven" value="{{ old('fecven') }}" required>
            </div>
            <div class="form-pie">
            <button type="submit" class="btn principal"><i class="fas fa-box-open"></i> Registrar entrada</button>
            </div>
        </form>
    </div>

    <h2 class="seccion"><i class="fas fa-boxes-stacked"></i> Lotes</h2>
    <form method="GET" action="{{ route('farmacia.lotes') }}" class="fm-filtros">
        <div class="campo-buscar"><i class="fas fa-magnifying-glass"></i><input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar por lote o medicamento"></div>
        <select name="estado">
            <option value="">Todos los estados</option>
            @foreach ($estados as $e)
                <option value="{{ $e }}" @selected($estado === $e)>{{ $e }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn"><i class="fas fa-filter"></i> Filtrar</button>
        @if ($buscar !== '' || $estado !== '')
            <a href="{{ route('farmacia.lotes') }}" class="btn"><i class="fas fa-xmark"></i> Limpiar</a>
        @endif
    </form>

    <div class="card tarjeta-seccion" style="overflow-x: auto;">
        <div class="ts-cuerpo">
        <table class="fm-tabla">
            <thead>
                <tr>
                    <th>Lote</th>
                    <th>Medicamento</th>
                    <th>Ingreso</th>
                    <th>Vence</th>
                    <th>Disponible / Ingresado</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lotes as $l)
                    <tr>
                        <td>
                            <span class="codigo">{{ $l->COD_LOT }}</span>
                            <div style="color: var(--suave); font-size: 12px;">{{ $l->NRO_LOT }}</div>
                        </td>
                        <td><strong>{{ $l->DES_MED }}</strong></td>
                        <td>{{ $l->FECING_LOT }}</td>
                        <td><span class="fm-num">{{ $l->FECVEN_LOT }}</span></td>
                        <td><span class="fm-num">{{ $l->CANDIS_LOT }} / {{ $l->CANING_LOT }}</span></td>
                        <td><span class="badge {{ $claseLote[$l->ESTADO] ?? '' }}">{{ $l->ESTADO }}</span></td>
                        <td>
                            @if ((int) $l->CANDIS_LOT > 0)
                                <a href="{{ route('farmacia.lotes.baja', $l->COD_LOT) }}" class="btn peligro"><i class="fas fa-arrow-down-wide-short"></i> Dar de baja</a>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="ts-vacio"><i class="fas fa-box-open"></i>No hay lotes con esos filtros.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
@endsection