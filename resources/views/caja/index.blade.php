@extends('layouts.admin')

@section('titulo', 'Caja')

@push('head')
<style>
    /* ===== Caja: presentación (solo estilos) ===== */
    .cj-estado { display: inline-flex; align-items: center; gap: 8px; margin-top: 8px; padding: 5px 12px; border-radius: 999px; font-size: 12.5px; font-weight: 700; }
    .cj-estado::before { content: ""; width: 8px; height: 8px; border-radius: 50%; background: currentColor; }
    .cj-estado.abierta { background: #e3f1e8; color: #25603d; border: 1px solid #c3dfcc; }
    .cj-estado.cerrada { background: #fbeee3; color: #8a4a1d; border: 1px solid #f0d3bb; }
    .cj-apertura { max-width: 620px; }
    .cj-apertura .ts-cuerpo { padding: 20px 22px 22px; }
    .cj-apertura label, .cj-cierre label { display: block; font-size: 12.5px; font-weight: 700; color: #3e4a44; margin-bottom: 6px; }
    .cj-monto { position: relative; margin-bottom: 16px; }
    .cj-monto::before { content: "Bs"; position: absolute; left: 1px; top: 1px; bottom: 1px; width: 48px; display: grid; place-items: center; font-weight: 800; font-size: 13px;
        color: var(--cies-dark); background: var(--cies-bg); border-right: 1.5px solid var(--cies-borde); border-radius: 10px 0 0 10px; }
    .cj-monto input { width: 100%; height: 46px; padding: 0 14px 0 62px !important; margin: 0 !important; border: 1.5px solid var(--borde-input); border-radius: 11px; font-size: 18px; font-weight: 700;
        font-variant-numeric: tabular-nums; color: var(--titulo); background: #fff; }
    .cj-monto input:focus { outline: none; border-color: var(--cies); box-shadow: 0 0 0 4px var(--foco); }
    .cj-ayuda { display: flex; gap: 8px; align-items: center; margin: 14px 0 0; font-size: 12.5px; color: var(--suave); }
    .cj-resumen { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 26px; }
    @media (max-width: 1200px) { .cj-resumen { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .cj-resumen .estado-tarjeta .num { font-size: 24px; font-variant-numeric: tabular-nums; }
    .cj-tabla td { vertical-align: middle; }
    .cj-tabla td.monto, .cj-tabla th.monto { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .cj-tabla td.saldo strong { color: var(--naranja-dark); font-size: 15px; }
    .cj-sub { display: block; color: var(--suave); font-size: 12px; margin-top: 2px; }
    .cj-cab-buscar { display: flex; gap: 8px; align-items: center; margin: 0; }
    .cj-cab-buscar .campo-buscar { position: relative; display: block; flex: 0 1 340px; }
    .cj-cab-buscar .campo-buscar i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--suave); font-size: 13px; pointer-events: none; }
    .cj-cab-buscar .campo-buscar input { width: 100%; height: 40px; padding: 0 12px 0 36px; margin: 0; border: 1.5px solid var(--borde-input); border-radius: 10px; font: inherit; font-size: 14px; background: #fff; }
    .cj-cab-buscar .campo-buscar input:focus { outline: none; border-color: var(--cies); box-shadow: 0 0 0 3px var(--foco); }
    .card.formulario.cj-cierre { max-width: 1000px; }
    .card.formulario.cj-apertura { max-width: 620px; }
    .cj-anular { display: flex; gap: 6px; margin-top: 8px; }
    .cj-anular input { flex: 1; min-width: 190px; padding: 7px 10px !important; border: 1.5px solid var(--borde-input) !important; border-radius: 9px !important; font-size: 13px !important; background: #fff; }
    .cj-anular input:focus { outline: none; border-color: #e3a59b !important; box-shadow: 0 0 0 3px rgba(192,80,77,.12); }
    .cj-cierre .ts-cuerpo { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 22px; align-items: start; }
    @media (max-width: 1000px) { .cj-cierre .ts-cuerpo { grid-template-columns: 1fr; } }
    .cj-cierre table { border: 1px solid var(--tsl); border-radius: 12px; border-collapse: separate; border-spacing: 0; overflow: hidden; margin: 0 !important; }
    .cj-cierre form { background: #fffaf5; border: 1px solid #f0dccb; border-radius: 14px; padding: 18px; }
    .cj-esperado { display: flex; justify-content: space-between; align-items: center; padding: 10px 14px; margin-bottom: 14px; border-radius: 10px; background: #fff; border: 1px dashed #e8c9ae; font-size: 13px; color: var(--suave); }
    .cj-esperado strong { font-size: 17px; color: var(--naranja-dark); font-variant-numeric: tabular-nums; }
</style>
@endpush

@php
    $bs = fn ($n) => 'Bs ' . number_format((float) $n, 2, '.', ',');
@endphp

@section('contenido')
    @if (!$caja)
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-cash-register"></i></div>
        <div class="enc-txt">
            <h1>Caja</h1>
            <p class="sub">No tienes una caja abierta. Ábrela para registrar cobros (RN26).</p>
            <span class="cj-estado cerrada">Caja cerrada</span>
        </div>
    </div>

        <div class="card formulario tarjeta-seccion cj-apertura">
            <div class="ts-cab"><h2><i class="fas fa-lock-open"></i> Apertura de caja</h2></div>
            <div class="ts-cuerpo">
            <form method="POST" action="{{ route('caja.abrir') }}">
                @csrf
                <label for="monto">Monto inicial en efectivo (Bs)</label>
                <div class="cj-monto"><input id="monto" type="number" name="monto" min="0" max="100000" step="0.01" value="{{ old('monto', '0.00') }}" required></div>
                <button type="submit" class="btn principal"><i class="fas fa-lock-open"></i> Abrir caja</button>
            </form>
            </div>
        </div>
    @else
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-cash-register"></i></div>
        <div class="enc-txt">
            <h1>Caja</h1>
            <p class="sub">
                Caja <strong>{{ $caja->COD_CAJ }}</strong> abierta el {{ \Carbon\Carbon::parse($caja->FECAPE_CAJ)->format('d/m/Y H:i') }}.
            </p>
            <span class="cj-estado abierta">Caja abierta</span>
        </div>
    </div>

        <div class="cj-resumen">
            <div class="estado-tarjeta" style="--c: #4C7D5F; --cb: #e6f1ea;"><div class="ico"><i class="fas fa-door-open"></i></div><div><div class="num">{{ $bs($caja->MONAPE_CAJ) }}</div><div class="lbl">Apertura</div></div></div>
            <div class="estado-tarjeta" style="--c: #2F5A40; --cb: #e3efe7;"><div class="ico"><i class="fas fa-sack-dollar"></i></div><div><div class="num">{{ $bs($resumen['total']) }}</div><div class="lbl">Cobrado (confirmado)</div></div></div>
            <div class="estado-tarjeta" style="--c: #CC783C; --cb: #fbeee3;"><div class="ico"><i class="fas fa-money-bill-wave"></i></div><div><div class="num">{{ $bs($resumen['esperado']) }}</div><div class="lbl">Efectivo esperado en caja</div></div></div>
            <div class="estado-tarjeta" style="--c: #C0504D; --cb: #fdeceb;"><div class="ico"><i class="fas fa-ban"></i></div><div><div class="num" style="color:#b42323;">{{ $resumen['anulados'] }}</div><div class="lbl">Cobros anulados</div></div></div>
        </div>

        @if ($pendientes->isNotEmpty())
            <div class="card tarjeta-seccion naranja" style="overflow-x: auto; margin-bottom: 28px;">
                <div class="ts-cab"><h2><i class="fas fa-triangle-exclamation"></i> Cobros sin comprobante</h2></div>
                <div class="ts-cuerpo">
            <div class="alerta aviso">El pago está registrado, pero Quarkus no generó el comprobante. Reintenta antes de cerrar la caja.</div>
                <table class="cj-tabla">
                    <thead><tr><th>Cobro</th><th>Fecha</th><th>Paciente</th><th>Cita</th><th>Monto</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($pendientes as $p)
                            <tr>
                                <td><span class="codigo">{{ $p->COD_PAG }}</span></td>
                                <td class="nowrap">{{ \Carbon\Carbon::parse($p->FEC_PAG)->format('d/m H:i') }}</td>
                                <td><strong>{{ $p->NOM_PAC }} {{ $p->APE_PAC }}</strong></td>
                                <td><span class="codigo">{{ $p->COD_CIT }}</span></td>
                                <td class="monto"><strong>{{ $bs($p->MON_PAG) }}</strong></td>
                                <td>
                                    <form method="POST" action="{{ route('caja.comprobante.reintentar', $p->COD_PAG) }}">
                                        @csrf
                                        <button type="submit" class="btn principal">Reintentar comprobante</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        @endif

        <div class="card tarjeta-seccion" style="overflow-x: auto; margin-bottom: 28px;">
        <div class="ts-cab">
        <h2><i class="fas fa-hand-holding-dollar"></i> Citas con saldo por cobrar</h2>
        <form method="GET" action="{{ route('caja.dashboard') }}" class="cj-cab-buscar">
            <div class="campo-buscar"><i class="fas fa-magnifying-glass"></i><input type="text" name="buscar" value="{{ $buscar }}" placeholder="CI, nombre, apellido o código de cita"></div>
            <button type="submit" class="btn principal"><i class="fas fa-search"></i> Buscar</button>
            @if ($buscar !== '')
                <a href="{{ route('caja.dashboard') }}" class="btn"><i class="fas fa-xmark"></i> Limpiar</a>
            @endif
        </form>
        </div>
        <div class="ts-cuerpo">
            <table class="cj-tabla">
                <thead><tr><th>Cita</th><th>Fecha</th><th>Paciente</th><th>Servicio</th><th class="monto">Precio</th><th class="monto">Pagado</th><th class="monto">Saldo</th><th></th></tr></thead>
                <tbody>
                    @forelse ($porCobrar as $c)
                        <tr>
                            <td><span class="codigo">{{ $c->COD_CIT }}</span> <div style="color: var(--suave); font-size: 12px;"><span class="badge estado-{{ \Illuminate\Support\Str::slug($c->EST_CIT) }}">{{ $c->EST_CIT }}</span></div></td>
                            <td><span class="fecha-hora"><span class="f-dia">{{ \Carbon\Carbon::parse($c->FEC_CIT)->format('d/m/Y') }}</span> <span class="f-hora">{{ substr($c->HOR_CIT, 0, 5) }}</span></span></td>
                            <td><strong>{{ $c->NOM_PAC }} {{ $c->APE_PAC }}</strong> <div style="color: var(--suave); font-size: 12px;">CI {{ $c->CI_PAC }}</div></td>
                            <td>{{ $c->NOM_SRV }} <div style="color: var(--suave); font-size: 12px;">{{ $c->TIT_EMP }} {{ $c->APE_EMP }}</div></td>
                            <td class="monto">{{ $bs($c->PRE_SRV) }}</td>
                            <td class="monto">{{ $bs($c->PAGADO) }}</td>
                            <td class="monto saldo"><strong>{{ $bs($c->SALDO) }}</strong></td>
                            <td class="acciones"><a href="{{ route('caja.cobrar', $c->COD_CIT) }}" class="btn principal"><i class="fas fa-cash-register"></i> Cobrar</a>
                                <a href="{{ route('ordenes.pago', $c->COD_CIT) }}" class="btn sm" title="Orden de pago"><i class="fas fa-file-invoice-dollar"></i> OP</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><div class="ts-vacio"><i class="fas fa-circle-check"></i>No hay citas con saldo pendiente{{ $buscar !== '' ? ' para esa búsqueda' : '' }}.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        </div>

        <div class="card tarjeta-seccion" style="overflow-x: auto; margin-bottom: 28px;">
        <div class="ts-cab"><h2><i class="fas fa-file-invoice"></i> Comprobantes de esta caja</h2></div>
        <div class="ts-cuerpo">
            <table class="cj-tabla">
                <thead><tr><th>N.º</th><th>Fecha</th><th>Paciente</th><th>Cita</th><th class="monto">Monto</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody>
                    @forelse ($comprobantes as $k)
                        <tr>
                            <td><span class="codigo">{{ $k->NRO_COM }}</span></td>
                            <td class="nowrap">{{ \Carbon\Carbon::parse($k->FEC_COM)->format('d/m H:i') }}</td>
                            <td><strong>{{ $k->NOM_PAC }} {{ $k->APE_PAC }}</strong></td>
                            <td><span class="codigo">{{ $k->COD_CIT }}</span></td>
                            <td class="monto"><strong>{{ $bs($k->MONTO_COM) }}</strong></td>
                            <td>
                                <span class="badge {{ $k->EST_COM === 'Emitido' ? 'activo' : 'critica' }}">{{ $k->EST_COM }}</span>
                                @if ($k->MOT_ANU)
                                    <div style="color: var(--suave); font-size: 12px; max-width: 220px;">{{ $k->MOT_ANU }}</div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('caja.pdf', $k->NRO_COM) }}" target="_blank" class="btn sm doc-pdf"><i class="fas fa-file-pdf"></i> PDF</a>
                                @if ($k->EST_COM === 'Emitido' && \Carbon\Carbon::parse($k->FEC_COM)->isToday())
                                    <form method="POST" action="{{ route('caja.anular', $k->NRO_COM) }}" class="cj-anular"
                                          onsubmit="return confirm('¿Anular el comprobante {{ $k->NRO_COM }}? El saldo volverá a quedar pendiente.');">
                                        @csrf
                                        <input type="text" name="motivo" minlength="10" maxlength="200" placeholder="Motivo (mín. 10 caracteres)" required>
                                        <button type="submit" class="btn sm peligro"><i class="fas fa-ban"></i> Anular</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="ts-vacio"><i class="fas fa-file-invoice"></i>Todavía no hay comprobantes en esta caja.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        </div>

        <div class="card formulario tarjeta-seccion naranja cj-cierre">
            <div class="ts-cab"><h2><i class="fas fa-lock"></i> Cierre de caja</h2></div>
            <div class="ts-cuerpo">
            <div>
            @if ($resumen['porMetodo']->isNotEmpty())
                <table style="margin-bottom: 16px;" class="cj-tabla">
                    <thead><tr><th>Método</th><th>Cobros</th><th class="monto">Total</th></tr></thead>
                    <tbody>
                        @foreach ($resumen['porMetodo'] as $m)
                            <tr><td>{{ $m->DES_MET }}</td><td>{{ $m->cantidad }}</td><td class="monto"><strong>{{ $bs($m->total) }}</strong></td></tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
            </div>
            <form method="POST" action="{{ route('caja.cerrar') }}"
                  onsubmit="return confirm('¿Cerrar la caja {{ $caja->COD_CAJ }}? No podrás registrar más cobros en ella.');">
                @csrf
                <label for="contado">Efectivo contado en caja (Bs). Esperado: {{ $bs($resumen['esperado']) }}</label>
                <div class="cj-monto"><input id="contado" type="number" name="contado" min="0" step="0.01" value="{{ old('contado') }}" required></div>
                <button type="submit" class="btn peligro"><i class="fas fa-lock"></i> Cerrar caja</button>
            </form>
            </div>
        </div>
    @endif

    @php
        $panel = app(\App\Services\IndicadoresRolService::class)->caja();
        // Solo presentación: colores de los gráficos con la paleta de la clínica (los datos no cambian).
        foreach ($panel['graficos'] as $i => $gr) {
            if ($gr['id'] === 'cj-14') {
                $panel['graficos'][$i]['op']['colores'] = ['#E0A93B', '#4C7D5F'];
            } elseif ($gr['id'] === 'cj-hora' && !empty($gr['series']['Monto'])) {
                $maxH = max($gr['series']['Monto']);
                $panel['graficos'][$i]['op']['colores'] = array_map(fn ($v) => $maxH > 0 && $v == $maxH ? '#CC783C' : '#7FA58C', $gr['series']['Monto']);
            }
        }
    @endphp
    <h2 class="seccion"><i class="fas fa-chart-column"></i> Indicadores</h2>
    @include('partials.panel-graficos', ['panel' => $panel])
@endsection
