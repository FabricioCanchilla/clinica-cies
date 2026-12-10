@extends('layouts.admin')

@section('titulo', 'Reprogramar cita')

@push('head')
<style>
    /* ===== Paciente · Reprogramar cita: presentación ===== */
    .rp-form { max-width: 940px !important; border-top: 4px solid var(--cies); padding: 26px 28px !important; }
    .rp-form .resumen { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; border: 0; border-radius: 0; overflow: visible; margin-bottom: 18px; }
    @media (max-width: 900px) { .rp-form .resumen { grid-template-columns: 1fr; } }
    .rp-form .resumen > div { position: relative; display: flex; flex-direction: column; justify-content: flex-start; gap: 4px; padding: 14px 16px 14px 62px; border: 1px solid var(--borde); border-radius: 12px; background: #fbfcfb; }
    .rp-form .resumen > div:last-child { border-bottom: 1px solid var(--borde); }
    .rp-form .resumen > div::before { font-family: 'Font Awesome 6 Free'; font-weight: 900; font-size: 15px; position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 36px; height: 36px; border-radius: 10px;
        display: grid; place-items: center; background: var(--cies-bg); color: var(--cies-dark); }
    .rp-form .resumen > div:nth-child(1)::before { content: "\f073"; background: var(--naranja-bg); color: var(--naranja-dark); }
    .rp-form .resumen > div:nth-child(2)::before { content: "\f0f0"; }
    .rp-form .resumen > div:nth-child(3)::before { content: "\f0f1"; }
    .rp-form .resumen span:first-child { font-size: 11.5px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--suave); }
    .rp-form .resumen span:last-child { text-align: left; font-size: 15px; font-weight: 700; color: var(--titulo); }
    .rp-aviso { display: flex; align-items: flex-start; gap: 12px; background: #fdf7f2 !important; border: 1px solid #f1dccb !important; border-left: 4px solid #CC783C !important; color: #6b3d1c !important; border-radius: 12px; padding: 14px 18px; line-height: 1.5; }
    .rp-aviso > i { width: 30px; height: 30px; border-radius: 9px; display: grid; place-items: center; background: #fbe9dc; color: #b9662b; flex-shrink: 0; margin-top: -2px; }
    .rp-bloque { background: #f6f9f7; border: 1px solid var(--cies-borde); border-radius: 14px; padding: 18px 18px 6px; }
    .rp-form label[for] { display: flex; align-items: center; gap: 9px; }
    .rp-form label[for]::before { font-family: 'Font Awesome 6 Free'; font-weight: 900; font-size: 12px; width: 26px; height: 26px; border-radius: 8px; display: grid; place-items: center; background: #fff; border: 1px solid var(--cies-borde); color: var(--cies-dark); flex-shrink: 0; }
    .rp-form label[for=fecha]::before { content: "\f783"; }
    .rp-form label[for=hora]::before { content: "\f017"; }
    .rp-form select, .rp-form input { border-width: 1.5px; border-radius: 10px; background: #fff; }
    .rp-form select:focus, .rp-form input:focus { outline: none; border-color: var(--cies); box-shadow: 0 0 0 3px var(--foco); }
    .rp-form .acciones { display: flex; flex-wrap: wrap; gap: 10px; padding-top: 18px; margin-top: 18px; border-top: 1px solid var(--borde); }
</style>
@endpush

@section('contenido')
<div class="encabezado-pagina">
    <div class="enc-ico"><i class="fas fa-calendar-days"></i></div>
    <div class="enc-txt">
<h1>Reprogramar cita {{ $cita->COD_CIT }}</h1>
<p class="sub">Elige una nueva fecha y hora con el mismo médico.</p>
    </div>
</div>

<div class="card formulario ancho rp-form">
    <div class="resumen">
        <div><span>Fecha actual</span><span>{{ \Carbon\Carbon::parse($cita->FEC_CIT)->format('d/m/Y') }} a las {{ substr($cita->HOR_CIT, 0, 5) }}</span></div>
        <div><span>Médico</span><span>{{ $cita->TIT_EMP }} {{ $cita->NOM_EMP }} {{ $cita->APE_EMP }}</span></div>
        <div><span>Servicio</span><span>{{ $cita->NOM_SRV }}</span></div>
    </div>

    <div class="alerta info rp-aviso">
        <i class="fas fa-circle-info"></i>
        <span>RN22: se puede reprogramar hasta 24 horas antes y como máximo 2 veces (usadas: {{ $veces }} de 2).
        El anticipo pagado se traslada a la nueva fecha.</span>
    </div>

    <form method="POST" action="{{ route('paciente.citas.reprogramar.guardar', $cita->COD_CIT) }}">
        @csrf
        <div class="rp-bloque">
        <div class="fila">
            <div>
                <label for="fecha">Nueva fecha</label>
                <input type="date" id="fecha" name="fecha" min="{{ $minFecha }}" max="{{ $maxFecha }}" value="{{ old('fecha') }}" required>
            </div>
            <div>
                <label for="hora">Nueva hora (mismo médico)</label>
                <select id="hora" name="hora" required>
                    <option value="">Primero elige la fecha</option>
                </select>
            </div>
        </div>
        </div>

        <div class="acciones">
            <button type="submit" class="btn principal"><i class="fas fa-calendar-alt"></i> Reprogramar</button>
            <a href="{{ route('paciente.dashboard') }}#mis-citas" class="btn"><i class="fas fa-arrow-left"></i> Volver</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const selHora = document.getElementById('hora');
    document.getElementById('fecha').addEventListener('change', async (e) => {
        selHora.innerHTML = '<option value="">Buscando horarios...</option>';
        const url = '{{ route('paciente.citas.horarios') }}'
            + '?medico={{ $cita->COD_EMP }}&fecha=' + encodeURIComponent(e.target.value);
        try {
            const r = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const horas = r.ok ? await r.json() : [];
            selHora.innerHTML = '<option value="">' + (horas.length ? 'Selecciona la hora' : 'Sin horarios libres ese día') + '</option>';
            horas.forEach(h => selHora.insertAdjacentHTML('beforeend', `<option value="${h}">${h}</option>`));
        } catch (_) {
            selHora.innerHTML = '<option value="">No se pudieron cargar los horarios</option>';
        }
    });
</script>
@endpush
