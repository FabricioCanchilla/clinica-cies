@extends('layouts.admin')

@section('titulo', 'Camas e internación')

@push('head')
<style>
    .camas { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; margin-bottom: 28px; }
    .cama { background: #fff; border: 1px solid var(--borde); border-radius: 14px; padding: 16px; border-top: 6px solid var(--cies); }
    .cama.Ocupada { border-top-color: #e11d48; }
    .cama.Limpieza { border-top-color: #eab308; }
    .cama.aislada { box-shadow: 0 0 0 2px #e11d48 inset; }
    .cama .cab { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
    .cama .nro { font-size: 20px; font-weight: 800; color: var(--titulo); }
    .cama .est { font-size: 11px; font-weight: 800; text-transform: uppercase; padding: 3px 10px; border-radius: 99px; }
    .est.Disponible { background: #dcebe1; color: #2d4c39; }
    .est.Ocupada { background: #fee2e2; color: #b91c1c; }
    .est.Limpieza { background: #fef3c7; color: #92400e; }
    .cama p { font-size: 13px; color: var(--texto); margin-bottom: 6px; line-height: 1.45; }
    .cama small { color: var(--suave); }
    .cama details { margin-top: 8px; border-top: 1px dashed var(--borde); padding-top: 8px; }
    .cama summary { cursor: pointer; font-size: 13px; font-weight: 700; color: var(--cies-dark); }
    .cama form { margin-top: 8px; }
    .cama select, .cama input[type=text], .cama textarea { width: 100%; padding: 7px 9px; margin-bottom: 8px; border: 1px solid var(--borde-input); border-radius: 8px; font: inherit; font-size: 13px; }
    .tarea { background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 10px; margin-top: 8px; font-size: 13px; }
    .tarea.Terminal { background: #fef2f2; border-color: #fecaca; }
    .tarea label { display: flex; gap: 8px; align-items: flex-start; margin: 5px 0; font-size: 13px; }
    .tag-ais { display: inline-block; background: #e11d48; color: #fff; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 6px; }
    .cama select.lista-pacientes, .cama select.lista-medicos { height: auto; }
    .cama select.lista-pacientes option, .cama select.lista-medicos option { padding: 4px 6px; }
    .cama select.lista-pacientes optgroup, .cama select.lista-medicos optgroup { font-size: 12px; color: var(--cies-dark); }
    .cama .sin-resultados { display: block; margin: -4px 0 8px; color: #b91c1c; }
    .reglas li { margin: 4px 0 4px 18px; font-size: 13px; color: var(--texto); }

    /* ===== Acabado visual (paleta de la clínica) ===== */
    .cm-resumen { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 22px; }
    @media (max-width: 1200px) { .cm-resumen { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .cm-resumen .estado-tarjeta .num { font-size: 28px; }
    details.cm-reglas { padding: 0; overflow: hidden; border-radius: 16px; border-left: 4px solid var(--cies); }
    details.cm-reglas > summary { list-style: none; display: flex; align-items: center; gap: 10px; padding: 16px 20px; font-size: 15px; color: var(--titulo); }
    details.cm-reglas > summary::-webkit-details-marker { display: none; }
    details.cm-reglas > summary i { width: 32px; height: 32px; border-radius: 9px; display: grid; place-items: center; background: var(--cies-bg); color: var(--cies-dark) !important; }
    details.cm-reglas > summary::after { content: ""; width: 8px; height: 8px; margin-left: auto; border-right: 2px solid var(--suave); border-bottom: 2px solid var(--suave); transform: rotate(45deg); transition: transform .2s; }
    details.cm-reglas[open] > summary::after { transform: rotate(-135deg); }
    details.cm-reglas[open] > summary { border-bottom: 1px solid var(--borde); background: #f7faf8; }
    details.cm-reglas .reglas { padding: 6px 22px 16px 8px; }
    .cama { --cc: #4C7D5F; --ccb: #e6f1ea; position: relative; border-radius: 16px; border: 1px solid var(--borde); border-top: 0; padding: 18px 18px 14px; box-shadow: var(--sombra); overflow: hidden; }
    .cama::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 5px; background: var(--cc); }
    .cama.Ocupada { --cc: #C0504D; --ccb: #fdeceb; }
    .cama.Limpieza { --cc: #E0A93B; --ccb: #fbf3e0; }
    .cama.aislada { box-shadow: 0 0 0 2px #C0504D inset, var(--sombra); }
    .cama .cab { margin-bottom: 4px; }
    .cama .nro { display: inline-flex; align-items: center; gap: 10px; font-size: 19px; }
    .cama .nro i { width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center; background: var(--ccb); color: var(--cc) !important; font-size: 15px !important; }
    .est.Disponible { background: #e3f1e8; color: #25603d; border: 1px solid #c3dfcc; }
    .est.Ocupada { background: #fdeceb; color: #a3302b; border: 1px solid #f4c2c2; }
    .est.Limpieza { background: #fbf3e0; color: #7a5a12; border: 1px solid #efd9a6; }
    .cama p a strong { color: var(--cies-prof); }
    .cama details { border-top: 1px solid #eef2ef; padding-top: 0; margin-top: 6px; }
    .cama details > summary { list-style: none; display: flex; align-items: center; gap: 8px; padding: 9px 2px; border-radius: 8px; transition: color .15s; }
    .cama details > summary::-webkit-details-marker { display: none; }
    .cama details > summary::after { content: ""; width: 7px; height: 7px; margin-left: auto; margin-right: 4px; border-right: 2px solid var(--tenue); border-bottom: 2px solid var(--tenue); transform: rotate(-45deg); transition: transform .2s; }
    .cama details[open] > summary::after { transform: rotate(45deg); }
    .cama details > summary:hover { color: var(--cies-prof); }
    .cama details > summary i { width: 24px; height: 24px; border-radius: 7px; display: grid; place-items: center; font-size: 11px; background: var(--cies-bg); color: var(--cies-dark); }
    .cama details > summary .fa-triangle-exclamation { background: var(--naranja-bg); color: var(--naranja-dark); }
    .cama details > summary .fa-virus { background: #fdeceb; color: #a3302b; }
    .cama details[open] { padding-bottom: 8px; }
    .cama > form .btn.acento { margin-top: 6px; }
    .cama select, .cama input[type=text], .cama textarea { border-width: 1.5px; border-radius: 9px; background: #fff; }
    .cama select:focus, .cama input[type=text]:focus { outline: none; border-color: var(--cies); box-shadow: 0 0 0 3px var(--foco); }
    .tarea { background: #fcf7ea; border: 1px solid #efd9a6; border-left: 4px solid #E0A93B; border-radius: 12px; padding: 12px 12px 10px; }
    .tarea.Terminal { background: #fdf1f0; border-color: #f4c2c2; border-left-color: #C0504D; }
    .tarea > strong { color: var(--titulo); }
    .tarea input[type=checkbox] { accent-color: var(--cies-dark); width: 16px; height: 16px; margin-top: 2px; flex-shrink: 0; }
    .tag-ais { background: #fdeceb; color: #a3302b; border: 1px solid #f4c2c2; padding: 3px 10px; border-radius: 999px; }
    .cm-tabla td { vertical-align: middle; }
</style>
@endpush

@section('contenido')
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-bed"></i></div>
        <div class="enc-txt">
    <h1>Camas e internación</h1>
    <p class="sub">Una cama solo se asigna si está disponible y limpia. Tras cada alta, o si la ropa de cama está sucia, la cama sale de servicio hasta completar su limpieza.</p>
        </div>
    </div>

    <div class="cm-resumen" data-vivo>
        @foreach (['Disponible' => ['#4C7D5F', '#e6f1ea', 'fa-bed'], 'Ocupada' => ['#C0504D', '#fdeceb', 'fa-bed-pulse'], 'Limpieza' => ['#E0A93B', '#fbf3e0', 'fa-broom']] as $est => $color)
            <div class="estado-tarjeta" style="--c: {{ $color[0] }}; --cb: {{ $color[1] }};"><div class="ico"><i class="fas {{ $color[2] }}"></i></div><div><div class="num" style="color: {{ $color[0] }};">{{ $porEstado[$est] ?? 0 }}</div><div class="lbl">Camas «{{ $est }}»</div></div></div>
        @endforeach
        <div class="estado-tarjeta" style="--c: #A65A2C; --cb: #f6e6dc;"><div class="ico"><i class="fas fa-virus"></i></div><div><div class="num" style="color:#A65A2C;">{{ $camas->filter(fn ($c) => !empty($c->AIS_INT))->count() }}</div><div class="lbl">Pacientes en aislamiento</div></div></div>
    </div>

    <details class="card cm-reglas" style="margin-bottom: 22px;">
        <summary style="cursor:pointer; font-weight:700;"><i class="fas fa-shield-virus" style="color:var(--cies);"></i> Reglas de bioseguridad que aplica el sistema</summary>
        <ul class="reglas" style="margin-top: 10px;">
            <li><strong>Limpieza rutinaria</strong> (alta normal, ropa sucia o manchada): cambio de sábanas y ropa de cama, desinfección de superficies y barandas, limpieza del colchón y la almohada.</li>
            <li><strong>Desinfección terminal</strong> (alta de un paciente con aislamiento como COVID-19, derrame de fluidos o contacto con un paciente infeccioso): todo lo anterior, ventilación del ambiente y al menos <strong>{{ $minTerminal }} minutos</strong> de acción del desinfectante. Antes de ese tiempo el sistema no libera la cama.</li>
            <li>Si se reporta un derrame en una cama que ya tenía una limpieza rutinaria pendiente, esa limpieza pasa a ser terminal.</li>
            <li>Ropa sucia en una cama ocupada genera una tarea de cambio; si el paciente está en aislamiento, se indica usar EPP y tratar la ropa como contaminada.</li>
        </ul>
    </details>

    <div class="camas" data-vivo>
        @foreach ($camas as $c)
            <div class="cama {{ $c->EST_CAM }} {{ !empty($c->AIS_INT) ? 'aislada' : '' }}">
                <div class="cab">
                    <span class="nro"><i class="fas fa-bed" style="color: var(--tenue); font-size: 16px;"></i> Cama {{ $c->NRO_CAM }}</span>
                    <span class="est {{ $c->EST_CAM }}">{{ $c->EST_CAM }}</span>
                </div>
                <p><small>{{ $c->NOM_SAL }} · {{ $c->UBI_SAL }}</small></p>

                @if ($c->COD_INT)
                    <p>
                        <a href="{{ route('enfermeria.internaciones.show', $c->COD_INT) }}" title="Signos, dosis, notas y balance"><strong>{{ $c->NOM_PAC }} {{ $c->APE_PAC }}</strong></a> <small>CI {{ $c->CI_PAC }}</small><br>
                        <small>Desde {{ \Carbon\Carbon::parse($c->FECING_INT)->format('d/m/Y H:i') }} · {{ $c->TIT_EMP }} {{ $c->APE_EMP }}</small><br>
                        {{ $c->MOT_INT }}
                    </p>
                    @if (!empty($c->AIS_INT))
                        <p><span class="tag-ais"><i class="fas fa-virus"></i> Aislamiento: {{ $c->AIS_INT }}</span></p>
                    @endif
                @endif

                {{-- Limpiezas abiertas --}}
                @foreach ($c->LIMPIEZAS as $l)
                    <div class="tarea {{ $l->TIP_LIM }}">
                        <strong><i class="fas fa-{{ $l->TIP_LIM === 'Terminal' ? 'biohazard' : 'broom' }}"></i> Limpieza {{ strtolower($l->TIP_LIM) }} · {{ $l->EST_LIM }}</strong><br>
                        <small>{{ $l->MOT_LIM }} · pedida {{ \Carbon\Carbon::parse($l->FECSOL_LIM)->format('d/m H:i') }}</small>
                        @if ($l->OBS_LIM)<br><small>{{ $l->OBS_LIM }}</small>@endif

                        @if ($l->EST_LIM === 'Pendiente')
                            <form method="POST" action="{{ route('enfermeria.limpiezas.iniciar', $l->COD_LIM) }}">
                                @csrf
                                <button class="btn sm principal"><i class="fas fa-play"></i> Iniciar limpieza</button>
                            </form>
                        @else
                            <br><small>En proceso desde {{ \Carbon\Carbon::parse($l->FECINI_LIM)->format('H:i') }}@if ($l->EJE_NOM) por {{ $l->EJE_NOM }} {{ $l->EJE_APE }}@endif</small>
                            @if ($l->TIP_LIM === 'Terminal')
                                <br><small style="color:#b91c1c; font-weight:700;">
                                    @if ($l->FALTAN_MIN > 0)
                                        <i class="fas fa-hourglass-half"></i> Ventilación y desinfectante: faltan {{ $l->FALTAN_MIN }} min (lista a las {{ $l->LISTO_EN }})
                                    @else
                                        <i class="fas fa-check"></i> Tiempo mínimo cumplido
                                    @endif
                                </small>
                            @endif
                            <form method="POST" action="{{ route('enfermeria.limpiezas.completar', $l->COD_LIM) }}">
                                @csrf
                                <label><input type="checkbox" name="sabanas" value="1" @checked($l->SAB_LIM)> Sábanas y ropa de cama retiradas y cambiadas{{ $l->TIP_LIM === 'Terminal' ? ' (embolsadas como contaminadas)' : '' }}</label>
                                <label><input type="checkbox" name="superficies" value="1" @checked($l->SUP_LIM)> Superficies, barandas y velador desinfectados{{ $l->TIP_LIM === 'Terminal' ? ' con hipoclorito al 0,5 %' : '' }}</label>
                                <label><input type="checkbox" name="colchon" value="1" @checked($l->COL_LIM)> Colchón y almohada limpios, funda cambiada</label>
                                @if ($l->TIP_LIM === 'Terminal')
                                    <label><input type="checkbox" name="ventilacion" value="1" @checked($l->VEN_LIM)> Ambiente ventilado (ventanas abiertas / recambio de aire)</label>
                                @endif
                                <input type="text" name="observacion" maxlength="150" placeholder="Observación (opcional)">
                                <button class="btn sm principal"><i class="fas fa-check-double"></i> Completar y liberar</button>
                            </form>
                        @endif
                    </div>
                @endforeach

                {{-- Acciones según el estado --}}
                @if ($c->EST_CAM === 'Disponible' && $c->LIMPIEZAS->isEmpty())
                    <details>
                        <summary><i class="fas fa-user-plus"></i> Internar paciente</summary>
                        <form method="POST" action="{{ route('enfermeria.camas.internar', $c->COD_CAM) }}">
                            @csrf
                            <input type="text" class="buscar-paciente" placeholder="Buscar paciente por nombre, apellido o CI" autocomplete="off">
                            <select name="paciente" class="lista-pacientes" size="6" required>
                                @php $conCita = $pacientes->where('CITA_HOY', true); $resto = $pacientes->where('CITA_HOY', false); @endphp
                                @if ($conCita->isNotEmpty())
                                    <optgroup label="Con cita hoy">
                                        @foreach ($conCita as $p)
                                            <option value="{{ $p->COD_PAC }}" data-medico="{{ $p->MED_HOY }}" data-motivo="{{ $p->MOT_HOY }}">{{ $p->HOR_HOY }} · {{ $p->APE_PAC }}, {{ $p->NOM_PAC }} · CI {{ $p->CI_PAC }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                <optgroup label="Todos los pacientes">
                                    @foreach ($resto as $p)
                                        <option value="{{ $p->COD_PAC }}">{{ $p->APE_PAC }}, {{ $p->NOM_PAC }} · CI {{ $p->CI_PAC }}</option>
                                    @endforeach
                                </optgroup>
                            </select>
                            <small class="sin-resultados sin-pacientes" hidden>No hay pacientes con ese nombre o CI.</small>
                            <input type="text" class="buscar-medico" placeholder="Buscar médico tratante por nombre o especialidad" autocomplete="off">
                            <select name="medico" class="lista-medicos" size="6" required>
                                @foreach ($medicos->groupBy('DES_ESP') as $esp => $grupo)
                                    <optgroup label="{{ $esp }}">
                                        @foreach ($grupo as $m)
                                            <option value="{{ $m->COD_EMP }}">{{ $m->TIT_EMP }} {{ $m->NOM_EMP }} {{ $m->APE_EMP }} · {{ $m->DES_ESP }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <small class="sin-resultados sin-medicos" hidden>No hay médicos con ese nombre o especialidad.</small>
                            <input type="text" name="motivo" maxlength="200" placeholder="Motivo de la internación" required>
                            <select name="aislamiento">
                                <option value="">Sin aislamiento</option>
                                @foreach ($aislamientos as $a)<option value="{{ $a }}">Aislamiento {{ $a }}</option>@endforeach
                            </select>
                            <button class="btn sm principal"><i class="fas fa-bed"></i> Internar</button>
                        </form>
                    </details>
                @endif

                @if ($c->COD_INT)
                    <details>
                        <summary><i class="fas fa-virus"></i> Aislamiento del paciente</summary>
                        <form method="POST" action="{{ route('enfermeria.internaciones.aislamiento', $c->COD_INT) }}">
                            @csrf
                            <select name="aislamiento">
                                <option value="">Sin aislamiento</option>
                                @foreach ($aislamientos as $a)<option value="{{ $a }}" @selected($c->AIS_INT === $a)>{{ $a }}</option>@endforeach
                            </select>
                            <button class="btn sm"><i class="fas fa-save"></i> Guardar</button>
                        </form>
                    </details>
                    <form method="POST" action="{{ route('enfermeria.internaciones.alta', $c->COD_INT) }}"
                          onsubmit="return confirm('¿Dar de alta al paciente? La cama quedará fuera de servicio hasta completar su limpieza{{ !empty($c->AIS_INT) ? ' TERMINAL' : '' }}.');">
                        @csrf
                        <button class="btn sm acento"><i class="fas fa-door-open"></i> Dar de alta</button>
                    </form>
                @endif

                <details>
                    <summary><i class="fas fa-triangle-exclamation"></i> Reportar ropa sucia o contaminación</summary>
                    <form method="POST" action="{{ route('enfermeria.camas.reportar', $c->COD_CAM) }}">
                        @csrf
                        <select name="motivo" required>
                            @foreach ($motivos as $m => $tipo)<option value="{{ $m }}">{{ $m }} → limpieza {{ strtolower($tipo) }}</option>@endforeach
                        </select>
                        <input type="text" name="observacion" maxlength="150" placeholder="Detalle (opcional)">
                        <button class="btn sm peligro"><i class="fas fa-flag"></i> Reportar</button>
                    </form>
                </details>
            </div>
        @endforeach
    </div>

    <div class="card tarjeta-seccion">
        <div class="ts-cab"><h2><i class="fas fa-broom"></i> Últimas limpiezas completadas</h2></div>
        <div class="ts-cuerpo">
        <div class="tabla">
        <table class="cm-tabla">
            <thead><tr><th>Cama</th><th>Tipo</th><th>Motivo</th><th>Pedida</th><th>Liberada</th><th class="derecha">Tiempo fuera de servicio</th><th>Realizó</th></tr></thead>
            <tbody>
                @forelse ($historial as $h)
                    <tr>
                        <td><strong>{{ $h->NRO_CAM }}</strong></td>
                        <td><span class="badge {{ $h->TIP_LIM === 'Terminal' ? 'critica' : 'media' }}">{{ $h->TIP_LIM }}</span></td>
                        <td>{{ $h->MOT_LIM }}</td>
                        <td>{{ \Carbon\Carbon::parse($h->FECSOL_LIM)->format('d/m H:i') }}</td>
                        <td>{{ \Carbon\Carbon::parse($h->FECFIN_LIM)->format('d/m H:i') }}</td>
                        <td class="derecha">{{ (int) \Carbon\Carbon::parse($h->FECSOL_LIM)->diffInMinutes(\Carbon\Carbon::parse($h->FECFIN_LIM)) }} min</td>
                        <td>{{ $h->NOM_EMP }} {{ $h->APE_EMP }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="ts-vacio"><i class="fas fa-broom"></i>Todavía no hay limpiezas completadas.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        </div>
    </div>

    @php
        $panel = app(\App\Services\IndicadoresRolService::class)->camas();
        // Solo presentación: colores de los gráficos con la paleta de la clínica (los datos no cambian).
        $tonoVerde = function ($v, $max) {
            $t = $max > 0 ? $v / $max : 0; $a = [168, 197, 178]; $b = [47, 90, 64];
            return sprintf('#%02x%02x%02x', ...array_map(fn ($x, $y) => (int) round($x + ($y - $x) * $t), $a, $b));
        };
        $coloresCama = ['Disponible' => '#4C7D5F', 'Ocupada' => '#C0504D', 'Limpieza' => '#E0A93B'];
        foreach ($panel['graficos'] as $g => $gr) {
            if ($gr['id'] === 'cm-est' && !empty($gr['etiquetas'])) {
                $panel['graficos'][$g]['op']['colores'] = array_map(fn ($e) => $coloresCama[$e] ?? '#9AA5A0', $gr['etiquetas']);
            } elseif ($gr['id'] === 'cm-lim') {
                $panel['graficos'][$g]['op']['colores'] = ['#E0A93B', '#D9895B', '#4C7D5F'];
            } elseif (in_array($gr['id'], ['cm-ing', 'cm-mot'], true) && !empty($gr['series'])) {
                $vals = array_values($gr['series'])[0];
                $maxV = $vals ? max($vals) : 0;
                $panel['graficos'][$g]['op']['colores'] = array_map(fn ($v) => $gr['id'] === 'cm-ing' ? ($maxV > 0 && $v == $maxV ? '#CC783C' : '#7FA58C') : $tonoVerde($v, $maxV), $vals);
            }
        }
    @endphp
    <h2 class="seccion"><i class="fas fa-chart-column"></i> Indicadores de camas e internación</h2>
    @include('partials.panel-graficos', ['panel' => $panel])
@endsection

@push('scripts')
<script>
// Buscadores del formulario de internación: filtran por nombre, apellido, CI o especialidad
// (sin importar tildes ni el orden de las palabras). Si el paciente tiene cita hoy,
// se propone su médico y el motivo de la cita.
function iniciarBuscadoresCamas() {
    const norm = t => (t || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

    function filtrar(lista, aviso, texto) {
        const palabras = norm(texto).split(/\s+/).filter(Boolean);
        let visibles = 0, primera = null;
        lista.querySelectorAll('option').forEach(function (o) {
            const grupo = o.parentElement.tagName === 'OPTGROUP' ? o.parentElement.label : '';
            const ok = palabras.every(p => norm(o.textContent + ' ' + grupo).includes(p));
            o.hidden = !ok;
            if (ok) { visibles++; primera = primera || o; }
        });
        lista.querySelectorAll('optgroup').forEach(g => g.hidden = !g.querySelector('option:not([hidden])'));
        aviso.hidden = visibles > 0;
        if (lista.selectedOptions[0] && lista.selectedOptions[0].hidden) lista.value = '';
        if (visibles === 1) { lista.value = primera.value; lista.dispatchEvent(new Event('change')); }
    }

    function conectar(form, claseInput, claseLista, claseAviso) {
        const input = form.querySelector(claseInput);
        const lista = form.querySelector(claseLista);
        const aviso = form.querySelector(claseAviso);
        if (!input || !lista) return null;
        input.addEventListener('input', () => filtrar(lista, aviso, input.value));
        input.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown') { e.preventDefault(); lista.focus(); }
            if (e.key === 'Enter') { e.preventDefault(); }
        });
        return { input, lista, aviso };
    }

    document.querySelectorAll('form').forEach(function (form) {
        const pac = conectar(form, '.buscar-paciente', '.lista-pacientes', '.sin-pacientes');
        const med = conectar(form, '.buscar-medico', '.lista-medicos', '.sin-medicos');
        if (!pac) return;
        pac.lista.addEventListener('change', function () {
            const o = pac.lista.selectedOptions[0];
            if (!o) return;
            const motivo = form.querySelector('input[name=motivo]');
            if (o.dataset.medico && med) {
                med.input.value = '';
                filtrar(med.lista, med.aviso, '');
                med.lista.value = o.dataset.medico;
            }
            if (o.dataset.motivo && motivo && !motivo.value) motivo.value = o.dataset.motivo;
        });
    });
}
iniciarBuscadoresCamas();
document.addEventListener('vivo:actualizado', iniciarBuscadoresCamas);
</script>
@endpush
