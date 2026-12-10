@extends('layouts.admin')

@section('titulo', 'Venta en mostrador')

@push('head')
<style>
    /* ===== Farmacia · Venta en mostrador: presentación ===== */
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
    .vm-form { max-width: 960px !important; border-top: 4px solid var(--cies); }
    .vm-form > form > .fila, .vm-form .solo-hosp { background: #fbfcfb; border: 1px solid var(--borde); border-radius: 12px; padding: 14px 16px 4px; margin-bottom: 14px; }
    .vm-form .vm-lbl-items { display: flex; align-items: center; gap: 10px; margin: 18px 0 10px; font-size: 15px; font-weight: 700; color: var(--titulo); }
    .vm-form .vm-lbl-items::before { content: "\f484"; font-family: 'Font Awesome 6 Free'; font-weight: 900; font-size: 13px; width: 30px; height: 30px; border-radius: 9px; display: grid; place-items: center; background: var(--cies-bg); color: var(--cies-dark); }
    #tabla-items { border: 1px solid var(--borde); border-radius: 12px; overflow: hidden; border-collapse: separate; border-spacing: 0; width: 100%; }
    #tabla-items thead th { background: #f3f7f4; color: var(--cies-prof); }
    #tabla-items tbody tr td { border-bottom: 1px solid #f0f2f1; }
    #tabla-items select, #tabla-items input { height: 42px; border: 1.5px solid var(--borde-input); border-radius: 10px; background: #fff; }
    #tabla-items select:focus, #tabla-items input:focus { outline: none; border-color: var(--cies); box-shadow: 0 0 0 3px var(--foco); }
    #tabla-items .it-imp { font-variant-numeric: tabular-nums; font-weight: 600; color: var(--titulo); }
    #tabla-items tfoot td { background: #f4f8f5; border-top: 2px solid var(--cies-borde); padding: 14px 16px !important; font-size: 16px; color: var(--cies-prof); }
    #tabla-items tfoot #total { font-size: 22px; font-variant-numeric: tabular-nums; color: var(--cies-prof); }
    .vm-form .form-pie { margin-top: 8px; }
    .vm-recibo { display: flex; align-items: center; gap: 12px; border-left: 4px solid var(--cies) !important; background: var(--cies-bg) !important; border-color: var(--cies-borde) !important; color: var(--cies-prof) !important; border-radius: 12px; padding: 14px 18px; }
    .vm-recibo a { color: var(--cies-prof); }
</style>
@endpush

@section('contenido')
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-cash-register"></i></div>
        <div class="enc-txt">
    <h1>Venta en mostrador</h1>
    <p class="sub">RF041: venta a pacientes ambulantes o consumo cargado a la cuenta de un hospitalizado. El stock sale por PEPS y se emite el recibo.</p>
        </div>
    </div>

    @if (session('recibo'))
        <div class="alerta info vm-recibo"><i class="fas fa-receipt"></i> Recibo listo:
            <a href="{{ route('farmacia.ventas.pdf', session('recibo')) }}" target="_blank"><strong>{{ session('recibo') }}</strong> (PDF)</a></div>
    @endif

    <div class="card formulario ancho vm-form" style="margin-bottom: 24px; max-width: 900px;">
        <form method="POST" action="{{ route('farmacia.ventas.guardar') }}" id="form-venta">
            @csrf
            <div class="fila">
                <div>
                    <label for="tipo">Tipo de venta</label>
                    <select id="tipo" name="tipo">
                        <option value="Ambulante" @selected(old('tipo') !== 'Hospitalizado')>Paciente ambulante / cliente</option>
                        <option value="Hospitalizado" @selected(old('tipo') === 'Hospitalizado')>Cargar a un hospitalizado</option>
                    </select>
                </div>
                <div class="solo-amb">
                    <label for="metodo">Método de pago</label>
                    <select id="metodo" name="metodo">
                        @foreach ($metodos as $m)<option value="{{ $m->COD_MET }}" @selected(old('metodo') === $m->COD_MET)>{{ $m->DES_MET }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div class="fila solo-amb">
                <div><label for="cliente">Nombre del cliente (opcional)</label><input id="cliente" name="cliente" maxlength="100" value="{{ old('cliente') }}"></div>
                <div><label for="ci">CI del paciente (opcional, vincula la venta)</label><input id="ci" name="ci" maxlength="10" value="{{ old('ci') }}"></div>
            </div>
            <div class="solo-hosp">
                <label for="internacion">Paciente internado</label>
                <select id="internacion" name="internacion">
                    <option value="">—</option>
                    @foreach ($internados as $i)<option value="{{ $i->COD_INT }}" @selected(old('internacion') === $i->COD_INT)>Cama {{ $i->NRO_CAM }} · {{ $i->APE_PAC }}, {{ $i->NOM_PAC }} · CI {{ $i->CI_PAC }}</option>@endforeach
                </select>
            </div>

            <label class="vm-lbl-items">Medicamentos</label>
            <div class="tabla">
            <table style="margin-bottom: 12px;" id="tabla-items" data-sin-herramientas>
                <thead><tr><th>Medicamento (stock vigente)</th><th style="width: 110px;">Cantidad</th><th class="derecha" style="width: 110px;">Importe</th></tr></thead>
                <tbody>
                @for ($i = 0; $i < 5; $i++)
                    <tr>
                        <td style="padding: 6px;">
                            <select name="items[{{ $i }}][med]" class="it-med" style="margin: 0;">
                                <option value="" data-pre="0">—</option>
                                @foreach ($catalogo as $m)
                                    <option value="{{ $m->COD_MED }}" data-pre="{{ $m->PRE_MED }}" @disabled($m->STOCK <= 0) @selected(old("items.$i.med") === $m->COD_MED)>
                                        {{ $m->DES_MED }} · Bs {{ number_format($m->PRE_MED, 2) }} · stock {{ $m->STOCK }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td style="padding: 6px;"><input type="number" min="1" max="1000" name="items[{{ $i }}][cantidad]" class="it-can" value="{{ old("items.$i.cantidad") }}" style="margin: 0;"></td>
                        <td class="derecha it-imp" style="padding: 6px;">0.00</td>
                    </tr>
                @endfor
                </tbody>
                <tfoot><tr><td colspan="2"><strong>Total Bs</strong></td><td class="derecha"><strong id="total">0.00</strong></td></tr></tfoot>
            </table>
            </div>
            <div class="form-pie">
            <button class="btn principal"><i class="fas fa-cash-register"></i> Registrar venta y emitir recibo</button>
            </div>
        </form>
    </div>

    <div class="card tarjeta-seccion">
        <div class="ts-cab"><h2><i class="fas fa-receipt"></i> Ventas de hoy</h2></div>
        <div class="ts-cuerpo">
        @if ($ventas->isEmpty())
            <div class="ts-vacio"><i class="fas fa-receipt"></i>Todavía no hay ventas hoy.</div>
        @else
            <div class="tabla">
            <table class="fm-tabla">
                <thead><tr><th>N°</th><th>Hora</th><th>Cliente</th><th>Tipo</th><th class="derecha">Total</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                @foreach ($ventas as $v)
                    <tr>
                        <td><span class="codigo">{{ $v->NRO_VEN }}</span></td>
                        <td><span class="fm-num">{{ \Carbon\Carbon::parse($v->FEC_VEN)->format('H:i') }}</span></td>
                        <td>{{ $v->CLI_VEN }}</td>
                        <td>{{ $v->TIP_VEN }}{{ $v->COD_INT ? ' · ' . $v->COD_INT : '' }}</td>
                        <td class="derecha"><strong class="fm-num">Bs {{ number_format($v->TOT_VEN, 2) }}</strong></td>
                        <td><span class="badge {{ $v->EST_VEN === 'Emitida' ? 'activo' : 'bloqueado' }}">{{ $v->EST_VEN }}</span></td>
                        <td>
                            <div class="acciones">
                                <a class="btn sm doc-pdf" target="_blank" href="{{ route('farmacia.ventas.pdf', $v->NRO_VEN) }}"><i class="fas fa-file-pdf"></i> Recibo</a>
                                @if ($v->EST_VEN === 'Emitida')
                                    <form method="POST" action="{{ route('farmacia.ventas.anular', $v->NRO_VEN) }}" class="form-anular">
                                        @csrf <input type="hidden" name="motivo">
                                        <button class="btn sm peligro">Anular</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            </div>
        @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const tipo = document.getElementById('tipo');
    const vista = () => {
        const h = tipo.value === 'Hospitalizado';
        document.querySelectorAll('.solo-amb').forEach(e => e.style.display = h ? 'none' : '');
        document.querySelectorAll('.solo-hosp').forEach(e => e.style.display = h ? '' : 'none');
    };
    const calcular = () => {
        let total = 0;
        document.querySelectorAll('#tabla-items tbody tr').forEach(tr => {
            const s = tr.querySelector('.it-med'), c = tr.querySelector('.it-can');
            const op = s.selectedOptions[0];
            const imp = parseFloat(op ? op.dataset.pre : 0) * parseInt(c.value || 0, 10);
            tr.querySelector('.it-imp').textContent = imp.toFixed(2); total += imp;
        });
        document.getElementById('total').textContent = total.toFixed(2);
    };
    document.querySelectorAll('.form-anular').forEach(f => f.addEventListener('submit', e => {
        const m = prompt('Motivo de la anulación (mínimo 5 caracteres)');
        if (!m || m.trim().length < 5) { e.preventDefault(); return; }
        f.querySelector('input[name=motivo]').value = m.trim();
    }));
    tipo.addEventListener('change', vista);
    document.getElementById('form-venta').addEventListener('input', calcular);
    document.getElementById('form-venta').addEventListener('change', calcular);
    vista(); calcular();
})();
</script>
@endpush
