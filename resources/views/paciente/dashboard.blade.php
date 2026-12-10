@extends('layouts.admin')

@section('titulo', 'Mi espacio de salud')

@push('head')
<style>
    /* Cada opción del menú lateral muestra su sección (sin JS se ven todas) */
    .js .seccion-paciente { display: none; }
    .js .seccion-paciente.visible { display: block; }
    .seccion-paciente { margin-bottom: 24px; scroll-margin-top: 90px; }

    /* ===== Portal del paciente: presentación (solo estilos) ===== */
    .seccion-paciente .bienvenida { position: relative; overflow: hidden; gap: 24px; padding: 28px 32px; border: 1px solid var(--cies-borde); border-left: 0; border-radius: 18px; box-shadow: var(--sombra);
        background: radial-gradient(circle at 94% 18%, rgba(204,120,60,.10), transparent 30%), linear-gradient(115deg, #e8f2ec 0%, #f5faf7 52%, #ffffff 100%); }
    .seccion-paciente .bienvenida::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background: linear-gradient(180deg, var(--naranja), #e0a06b); }
    .seccion-paciente .bienvenida::after { content: ""; position: absolute; right: -50px; bottom: -70px; width: 230px; height: 230px; border-radius: 50%; border: 30px solid rgba(76,125,95,.06); pointer-events: none; }
    .seccion-paciente .bienvenida img { height: 58px; padding: 10px; background: #fff; border-radius: 16px; box-shadow: 0 6px 16px -8px rgba(47,90,64,.45); flex-shrink: 0; }
    .seccion-paciente .bienvenida h1 { color: var(--cies-prof); margin-bottom: 6px; font-size: 26px; letter-spacing: -.02em; }
    .seccion-paciente .bienvenida p { position: relative; z-index: 1; margin: 0; max-width: 820px; font-size: 14.5px; color: #4f5c55; }

    .seccion-paciente .accesos { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
    @media (max-width: 1100px) { .seccion-paciente .accesos { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 640px) { .seccion-paciente .accesos { grid-template-columns: 1fr; } }
    .seccion-paciente a.acceso { --c: #2f5a40; --cb: #e6f1ea; position: relative; overflow: hidden; align-items: center; gap: 16px; padding: 20px 44px 20px 20px; border-radius: 16px; box-shadow: var(--sombra); }
    .seccion-paciente a.acceso:nth-child(2) { --c: #9a4d1c; --cb: #fbeee3; }
    .seccion-paciente a.acceso:nth-child(3) { --c: #2f5a40; --cb: #e6f1ea; }
    .seccion-paciente a.acceso:nth-child(4) { --c: #9a4d1c; --cb: #fbeee3; }
    .seccion-paciente a.acceso:nth-child(5) { --c: #2f5a40; --cb: #e6f1ea; }
    .seccion-paciente a.acceso:nth-child(6) { --c: #9a4d1c; --cb: #fbeee3; }
    .seccion-paciente a.acceso::before { content: ""; position: absolute; left: 0; top: 0; right: 0; height: 3px; background: var(--c); opacity: .75; }
    .seccion-paciente a.acceso::after { content: "\f054"; font-family: 'Font Awesome 6 Free'; font-weight: 900; font-size: 12px; position: absolute; right: 18px; top: 50%; transform: translateY(-50%);
        color: var(--c); opacity: .35; transition: opacity .15s, right .15s; }
    .seccion-paciente a.acceso:hover { transform: translateY(-2px); border-color: color-mix(in srgb, var(--c) 30%, #fff); box-shadow: 0 12px 24px -14px rgba(31,42,36,.4); }
    .seccion-paciente a.acceso:hover::after { opacity: 1; right: 14px; }
    .seccion-paciente .acceso .ico, .seccion-paciente .acceso:nth-child(even) .ico { width: 52px; height: 52px; border-radius: 14px; font-size: 21px; background: var(--cb); color: var(--c); }
    .seccion-paciente .acceso strong { font-size: 16px; margin-bottom: 4px; }
    .seccion-paciente .acceso span { display: block; font-size: 13px; }
    .seccion-paciente .acceso .cifra { display: inline-flex; align-items: center; margin-top: 10px; padding: 3px 10px; border-radius: 999px; font-size: 12.5px; font-weight: 700; color: var(--c); background: var(--cb); }

    .seccion-paciente h2.seccion { margin-top: 6px; }

    /* Tarjetas de cada sección */
    .seccion-paciente.card { padding: 24px 26px; border-radius: 18px; }
    .seccion-paciente .card-cabecera { padding-bottom: 16px; margin-bottom: 18px; border-bottom: 1px solid var(--borde); }
    .seccion-paciente .card-cabecera h2 { display: flex; align-items: center; gap: 12px; font-size: 19px; }
    .seccion-paciente .card-cabecera h2 i { width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; font-size: 16px; margin: 0;
        background: var(--cies-bg); color: var(--cies-dark); }
    #mi-historial .card-cabecera h2 i, #mis-resultados .card-cabecera h2 i, #mis-insumos .card-cabecera h2 i { background: var(--naranja-bg); color: var(--naranja-dark); }

    .seccion-paciente .tabla { border: 1px solid var(--borde); border-radius: 14px; }
    .seccion-paciente .tabla th { background: linear-gradient(180deg, #e9f3ec, #e2eee6); color: var(--cies-dark); }
    .seccion-paciente .tabla tbody tr:nth-child(even) td { background: #fafcfb; }
    .seccion-paciente .tabla tbody tr:hover td { background: #f1f8f3; }
    .seccion-paciente .tabla td { vertical-align: middle; }
    .seccion-paciente td.nowrap { font-weight: 600; color: var(--titulo); }
    .seccion-paciente .tabla .persona { gap: 10px; }
    .seccion-paciente .tabla .persona::before { width: 32px; height: 32px; font-size: 11.5px; }
    .seccion-paciente .hora { display: inline-flex; align-items: center; gap: 6px; font-weight: 600; color: var(--cies-dark); white-space: nowrap; }
    .seccion-paciente .hora::before { content: "\f017"; font-family: 'Font Awesome 6 Free'; font-weight: 400; color: var(--tenue); font-size: 12px; }

    #mis-citas .acciones { display: grid; grid-template-columns: repeat(2, max-content); gap: 6px; }
    #mis-citas .acciones > form, #mis-citas .acciones > a { margin: 0; }
    #mis-citas .acciones .btn.sm { width: 100%; justify-content: center; }
    #mis-citas .acciones .btn.aviso { background: #fdf6e7; border-color: #ecd4a2; color: #7a5a12; }
    .seccion-paciente .ayuda { display: flex; gap: 10px; align-items: flex-start; padding: 11px 14px; border-radius: 10px; background: #f7faf8; border-left: 3px solid var(--cies-borde); color: var(--suave); font-size: 13px; line-height: 1.55; }

    .seccion-paciente .vacio { padding: 36px 10px; }
    .seccion-paciente .vacio i { width: 56px; height: 56px; margin: 0 auto 12px; border-radius: 50%; display: grid; place-items: center; font-size: 22px; background: var(--cies-bg); color: var(--cies); }

    /* Mi perfil */
    #mi-perfil .resumen { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; border: 0; overflow: visible; }
    #mi-perfil .resumen div { flex-direction: column; gap: 4px; border: 1px solid var(--borde); border-radius: 12px; padding: 14px 16px; background: #fafcfb; }
    #mi-perfil .resumen span:first-child { font-size: 11px; font-weight: 700; color: var(--cies-dark); text-transform: uppercase; letter-spacing: .05em; }
    #mi-perfil .resumen span:last-child { text-align: left; font-size: 15px; color: var(--titulo); }
    #mi-perfil .ayuda { margin-top: 4px !important; max-width: 760px; }
    #mi-perfil .formulario { margin-top: 18px; }

    /* --- Ajustes de tablas y secciones --- */
    nav a:focus:not(:focus-visible) { outline: none; }
    .seccion-paciente .tabla-herr { background: #f7faf8; border: 1px solid var(--borde); border-radius: 14px; padding: 14px 16px; gap: 12px 14px; }
    .seccion-paciente .tabla-herr .btn { padding: 8px 14px; }
    .seccion-paciente .tabla td { font-size: 14px; }
    .seccion-paciente .tabla .persona { min-width: 210px; }
    .seccion-paciente .tabla .persona strong { font-weight: 600; line-height: 1.35; }
    .seccion-paciente .tabla .persona small { display: block; margin-top: 2px; font-size: 12px; color: var(--suave); }
    .seccion-paciente .fecha-hora { display: flex; flex-direction: column; line-height: 1.3; white-space: nowrap; }
    .seccion-paciente .fecha-hora .f-dia { font-weight: 700; color: var(--titulo); }
    .seccion-paciente .fecha-hora .f-hora { font-size: 12.5px; color: var(--suave); font-weight: 500; }
    .seccion-paciente .dx { font-weight: 600; color: var(--titulo); }
    .seccion-paciente .codigo { display: inline-block; font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', monospace; font-size: 12.5px; font-weight: 600; color: var(--cies-prof);
        background: #eef5f0; border: 1px solid #d6e7dc; padding: 2px 8px; border-radius: 6px; }
    .seccion-paciente td small { font-size: 12px; }
    .seccion-paciente .tipo-pago { display: inline-flex; padding: 3px 10px; border-radius: 999px; font-size: 12.5px; font-weight: 600; background: #fbeee3; color: #8a4a1d; border: 1px solid #f0d3bb; }
    .seccion-paciente .tipo-pago.saldo { background: #e3f1e8; color: #25603d; border-color: #c3dfcc; }
    .seccion-paciente .monto { font-variant-numeric: tabular-nums; color: var(--cies-prof); font-size: 15px; }
    .seccion-paciente .con-icono { display: inline-flex; align-items: center; gap: 8px; }
    .seccion-paciente .con-icono i { width: 26px; height: 26px; border-radius: 8px; display: grid; place-items: center; font-size: 12px; background: #eef2f0; color: #55625b; flex-shrink: 0; }
    .seccion-paciente .badge.estado-activa { background: #fbeee3; color: #8a4a1d; border: 1px solid #f0d3bb; }
    .seccion-paciente .badge.estado-confirmado { background: #e3f1e8; color: #25603d; border: 1px solid #c3dfcc; }
    .seccion-paciente .badge.estado-pendiente, .seccion-paciente .badge.estado-pendiente-de-verificacion { background: #fbf3e0; color: #7a5a12; border: 1px solid #efd9a6; }
    .seccion-paciente .badge.estado-anulado, .seccion-paciente .badge.estado-rechazado { background: #fde8e8; color: #b42323; border: 1px solid #f4c2c2; }
    .seccion-paciente .btn.sm.doc-pdf { color: #a63a2f; border-color: #efc6bf; background: #fff; }
    .seccion-paciente .btn.sm.doc-pdf:hover { background: #fdf1ef; border-color: #e3a59b; color: #a63a2f; }
    .seccion-paciente .btn.sm.doc-bajar { color: #25603d; border-color: #c3dfcc; background: #fff; }
    .seccion-paciente .btn.sm.doc-bajar:hover { background: #eef7f1; }
    .seccion-paciente td.derecha { white-space: nowrap; }
    .seccion-paciente td.derecha .btn + .btn { margin-left: 6px; }
    #mis-recetas td.obs, #mis-resultados td.res { color: var(--texto); }

    #mis-citas .tabla .persona { min-width: 170px; }
    #mis-citas .acciones .btn.sm { padding: 6px 10px; }
    /* Mi perfil: tarjetas de datos con ícono */
    #mi-perfil .resumen div { position: relative; padding-left: 62px; }
    #mi-perfil .resumen div::before { font-family: 'Font Awesome 6 Free'; font-weight: 900; position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
        width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center; font-size: 14px; background: var(--cies-bg); color: var(--cies-dark); }
    #mi-perfil .resumen div:nth-child(1)::before { content: "\f02a"; }
    #mi-perfil .resumen div:nth-child(2)::before { content: "\f2c2"; background: var(--naranja-bg); color: var(--naranja-dark); }
    #mi-perfil .resumen div:nth-child(3)::before { content: "\f007"; }
    #mi-perfil .resumen div:nth-child(4)::before { content: "\f1fd"; background: var(--naranja-bg); color: var(--naranja-dark); }
    #mi-perfil .formulario { max-width: 760px; background: #fff; border: 1px solid var(--borde); border-radius: 14px; padding: 20px 22px; }

    /* --- Color por sección (tonos suaves de la paleta) --- */
    .seccion-paciente.card { --sc: #2f5a40; --sb: #e6f1ea; --sl: #c9ddd0; position: relative; overflow: hidden; padding-top: 0; }
    #mi-historial { --sc: #9a4d1c; --sb: #fbeee3; --sl: #f0d3bb; }
    #mis-recetas { --sc: #2f5a40; --sb: #e6f1ea; --sl: #c9ddd0; }
    #mis-resultados { --sc: #9a4d1c; --sb: #fbeee3; --sl: #f0d3bb; }
    #mis-pagos { --sc: #2f5a40; --sb: #e6f1ea; --sl: #c9ddd0; }
    #mis-insumos { --sc: #9a4d1c; --sb: #fbeee3; --sl: #f0d3bb; }
    .seccion-paciente.card::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 4px; background: var(--sc); opacity: .85; }
    .seccion-paciente.card > .card-cabecera { margin: 0 -26px 18px; padding: 22px 26px 16px; border-bottom: 1px solid var(--sl);
        background: linear-gradient(180deg, color-mix(in srgb, var(--sb) 70%, #fff) 0%, #fff 100%); }
    .seccion-paciente.card .card-cabecera h2 i,
    #mi-historial .card-cabecera h2 i, #mis-resultados .card-cabecera h2 i, #mis-insumos .card-cabecera h2 i { background: var(--sc); color: #fff; box-shadow: 0 6px 14px -8px var(--sc); }
    .seccion-paciente.card .card-cabecera h2 { color: var(--titulo); }
    .seccion-paciente.card .tabla { border-color: var(--sl); }
    .seccion-paciente.card .tabla th { background: var(--sb); color: var(--sc); border-bottom: 1px solid var(--sl); }
    .seccion-paciente.card .tabla tbody tr:hover td { background: color-mix(in srgb, var(--sb) 55%, #fff); }
    .seccion-paciente.card .tabla tbody tr:hover td:first-child { box-shadow: inset 3px 0 0 var(--sc); }
    .seccion-paciente.card .tabla-herr { background: color-mix(in srgb, var(--sb) 35%, #fff); border-color: var(--sl); }
    .seccion-paciente.card .tabla-herr label { color: var(--sc); }
    .seccion-paciente.card .ayuda { border-left-color: var(--sc); background: color-mix(in srgb, var(--sb) 40%, #fff); }
    .seccion-paciente.card .vacio i { background: var(--sb); color: var(--sc); }
</style>
<script>document.documentElement.classList.add('js');</script>
@endpush

@section('contenido')
@php
    $proximas = $citas->whereIn('EST_CIT', ['Confirmada', 'Pendiente de pago'])->count();
    $porPagar = $citas->where('EST_CIT', 'Pendiente de pago')->count();
    // Solo presentación: avatar con iniciales y tono del médico
    $tonos = [['#2F5A40','#E3EFE7'],['#8A4A1D','#FBEFE5'],['#1E6E64','#E1F3F0'],['#7A5A12','#FBF3E0'],['#34507A','#E6EDF7'],['#7A3956','#F6E7EE']];
    $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
    $icoMetodo = function ($m) {
        $m = mb_strtolower((string) $m);
        return match (true) {
            str_contains($m, 'qr')        => 'fa-qrcode',
            str_contains($m, 'tarjeta')   => 'fa-credit-card',
            str_contains($m, 'efectivo')  => 'fa-money-bill-wave',
            str_contains($m, 'transfer')  => 'fa-building-columns',
            default                       => 'fa-wallet',
        };
    };
    $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
@endphp

{{-- ===================== INICIO ===================== --}}
<section class="seccion-paciente" id="inicio">
    <div class="bienvenida">
        <img src="{{ asset('images/logo-cies-icono.png') }}" alt="">
        <div>
            <h1>¡Bienvenido, {{ $paciente ? $paciente->NOM_PAC : auth()->user()->USR_USR }}!</h1>
            <p>Este es tu espacio personal de salud en la Clínica CIES. Desde aquí agendas y pagas tus citas,
               revisas tu historial, tus recetas y tus resultados de laboratorio.</p>
        </div>
    </div>

    @if ($porPagar > 0)
        <div class="alerta info">
            <i class="fas fa-lock"></i>
            Tienes {{ $porPagar }} {{ $porPagar === 1 ? 'cita pendiente' : 'citas pendientes' }} de pago. Paga el anticipo antes de que se libere el horario.
            <a href="#mis-citas" data-ir="mis-citas"><strong>Ver mis citas</strong></a>
        </div>
    @endif

    <div class="accesos">
        <a href="#mis-citas" data-ir="mis-citas" class="acceso">
            <div class="ico"><i class="fas fa-calendar-check"></i></div>
            <div><strong>Mis citas</strong><span>Agenda, paga, cancela o reprograma tus citas.</span>
                <span class="cifra">{{ $proximas }} {{ $proximas === 1 ? 'próxima' : 'próximas' }}</span></div>
        </a>
        <a href="#mi-historial" data-ir="mi-historial" class="acceso">
            <div class="ico"><i class="fas fa-file-medical"></i></div>
            <div><strong>Mi historial médico</strong><span>Consultas, médicos tratantes y diagnósticos.</span>
                <span class="cifra">{{ $historial->count() }} {{ $historial->count() === 1 ? 'consulta' : 'consultas' }}</span></div>
        </a>
        <a href="#mis-recetas" data-ir="mis-recetas" class="acceso">
            <div class="ico"><i class="fas fa-prescription"></i></div>
            <div><strong>Mis recetas</strong><span>Consulta y descarga tus recetas en PDF.</span>
                <span class="cifra">{{ $recetas->count() }} {{ $recetas->count() === 1 ? 'receta' : 'recetas' }}</span></div>
        </a>
        <a href="#mis-resultados" data-ir="mis-resultados" class="acceso">
            <div class="ico"><i class="fas fa-vials"></i></div>
            <div><strong>Mis resultados</strong><span>Resultados de laboratorio publicados.</span>
                <span class="cifra">{{ $resultados->count() }} {{ $resultados->count() === 1 ? 'resultado' : 'resultados' }}</span></div>
        </a>
        <a href="#mis-pagos" data-ir="mis-pagos" class="acceso">
            <div class="ico"><i class="fas fa-receipt"></i></div>
            <div><strong>Mis pagos</strong><span>Anticipos y saldos con sus comprobantes.</span>
                <span class="cifra">{{ $pagos->count() }} {{ $pagos->count() === 1 ? 'pago' : 'pagos' }}</span></div>
        </a>
        <a href="#mi-perfil" data-ir="mi-perfil" class="acceso">
            <div class="ico"><i class="fas fa-user-circle"></i></div>
            <div><strong>Mi perfil</strong><span>Consulta y actualiza tus datos de contacto.</span></div>
        </a>
    </div>

    @if ($paciente)
    @php
        $panel = app(\App\Services\IndicadoresRolService::class)->paciente($paciente->COD_PAC);
        // Solo presentación: colores de los gráficos con la paleta de la clínica (los datos no cambian).
        $coloresEstado = ['Atendida' => '#3F8A7A', 'Confirmada' => '#4C7D5F', 'En espera' => '#D9895B', 'En consulta' => '#86A873',
            'Pendiente de pago' => '#E0A93B', 'No asistió' => '#A65A2C', 'No asistio' => '#A65A2C', 'Cancelada' => '#C0504D', 'Expirada' => '#9AA5A0'];
        foreach ($panel['graficos'] as $i => $gr) {
            if ($gr['id'] === 'pc-est' && !empty($gr['etiquetas'])) {
                $panel['graficos'][$i]['op']['colores'] = array_map(fn ($e) => $coloresEstado[$e] ?? '#94A3B8', $gr['etiquetas']);
            } elseif ($gr['id'] === 'pc-esp' && !empty($gr['series']['Atenciones'])) {
                $maxEsp = max(1, max($gr['series']['Atenciones']));
                $panel['graficos'][$i]['op']['colores'] = array_map(function ($v) use ($maxEsp) {
                    $t = $v / $maxEsp; $a = [168, 197, 178]; $b = [47, 90, 64];
                    return sprintf('#%02x%02x%02x', ...array_map(fn ($x, $y) => (int) round($x + ($y - $x) * $t), $a, $b));
                }, $gr['series']['Atenciones']);
            } elseif ($gr['id'] === 'pc-pag' && !empty($gr['series']['Pagado'])) {
                $maxPag = max($gr['series']['Pagado']);
                $panel['graficos'][$i]['op']['colores'] = array_map(fn ($v) => $maxPag > 0 && $v == $maxPag ? '#2F5A40' : '#7FA58C', $gr['series']['Pagado']);
            }
        }
    @endphp
    <h2 class="seccion"><i class="fas fa-chart-column"></i> Mi resumen</h2>
    @include('partials.panel-graficos', ['panel' => $panel])
    @endif
</section>

{{-- ===================== MIS CITAS (RF007, RF008, RF009) ===================== --}}
<section class="seccion-paciente card" id="mis-citas">
    <div class="card-cabecera">
        <h2><i class="fas fa-calendar-check"></i> Mis citas médicas</h2>
        <a href="{{ route('paciente.citas.crear') }}" class="btn principal"><i class="fas fa-calendar-plus"></i> Agendar nueva cita</a>
    </div>

    @if ($citas->isEmpty())
        <div class="vacio"><i class="fas fa-calendar"></i> {{ request()->hasAny(['citas_q','citas_desde','citas_hasta']) ? 'No hay citas con esos filtros.' : 'No tienes citas médicas registradas.' }}</div>
    @else
        <div class="tabla">
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Médico</th>
                        <th>Servicio</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($citas as $cita)
                        <tr>
                            <td class="nowrap">{{ \Carbon\Carbon::parse($cita->FEC_CIT)->format('d/m/Y') }}</td>
                            <td><span class="hora">{{ substr($cita->HOR_CIT, 0, 5) }}</span></td>
                            <td><div class="persona" data-ini="{{ $iniciales($cita->NOM_EMP . ' ' . $cita->APE_EMP) }}" style="{{ $estilo($cita->NOM_EMP . $cita->APE_EMP) }}"><strong>{{ $cita->TIT_EMP }} {{ $cita->NOM_EMP }} {{ $cita->APE_EMP }}</strong></div></td>
                            <td>{{ $cita->NOM_SRV }}</td>
                            <td>{{ $cita->MOT_CIT ?? 'Sin motivo registrado' }}</td>
                            <td>
                                <span class="badge estado-{{ \Illuminate\Support\Str::slug($cita->EST_CIT) }}">{{ $cita->EST_CIT }}</span>
                            </td>
                            <td>
                                <div class="acciones">
                                    @if ($cita->EST_CIT === 'Pendiente de pago' && $cita->FECEXP_CIT && \Carbon\Carbon::parse($cita->FECEXP_CIT)->isFuture())
                                        <a href="{{ route('paciente.citas.pagar', $cita->COD_CIT) }}" class="btn sm acento">
                                            <i class="fas fa-lock"></i> Pagar anticipo
                                        </a>
                                    @endif

                                    @if ($cita->NRO_COM_ANT)
                                        <a href="{{ route('paciente.citas.comprobante', $cita->COD_CIT) }}" target="_blank" class="btn sm">
                                            <i class="fas fa-file-pdf"></i> {{ $cita->NRO_COM_ANT }}
                                        </a>
                                    @elseif ((int) $cita->ANTICIPOS > 0)
                                        <form method="POST" action="{{ route('paciente.citas.comprobante.reintentar', $cita->COD_CIT) }}">
                                            @csrf
                                            <button type="submit" class="btn sm aviso"><i class="fas fa-rotate-right"></i> Reintentar comprobante</button>
                                        </form>
                                    @endif

                                    @if (in_array($cita->EST_CIT, ['Confirmada', 'En espera', 'En consulta', 'Atendida'], true))
                                        <a href="{{ route('ordenes.pago', $cita->COD_CIT) }}" class="btn sm"><i class="fas fa-file-invoice-dollar"></i> Orden de pago</a>
                                    @endif

                                    {{-- RF009: cancelar o reprogramar (RN21, RN22) --}}
                                    @if (in_array($cita->EST_CIT, ['Confirmada', 'Pendiente de pago'], true))
                                        @php
                                            $horasCita = now()->diffInMinutes(\Carbon\Carbon::parse($cita->FEC_CIT . ' ' . $cita->HOR_CIT), false) / 60;
                                        @endphp
                                        @if ($cita->EST_CIT === 'Confirmada' && $horasCita >= 24)
                                            <a href="{{ route('paciente.citas.reprogramar', $cita->COD_CIT) }}" class="btn sm">
                                                <i class="fas fa-calendar-alt"></i> Reprogramar
                                            </a>
                                        @endif
                                        <form method="POST" action="{{ route('paciente.citas.cancelar', $cita->COD_CIT) }}"
                                              onsubmit="return confirm('{{ $cita->EST_CIT === 'Confirmada' && $horasCita < 24 ? 'Faltan menos de 24 horas: si cancelas, el anticipo NO se devuelve (RN21). ¿Cancelar de todos modos?' : '¿Seguro que quieres cancelar esta cita?' }}');">
                                            @csrf
                                            <button type="submit" class="btn sm peligro"><i class="fas fa-times"></i> Cancelar</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="ayuda" style="margin: 12px 0 0;">Puedes reprogramar hasta 24 horas antes y como máximo 2 veces (RN22). Si cancelas con menos de 24 horas, el anticipo no se devuelve (RN21).</p>
    @endif
</section>

{{-- ===================== MI HISTORIAL (RF012) ===================== --}}
<section class="seccion-paciente card" id="mi-historial">
    <div class="card-cabecera">
        <h2><i class="fas fa-file-medical"></i> Mi historial médico</h2>
    </div>

    @if ($historial->isEmpty())
        <div class="vacio"><i class="fas fa-notes-medical"></i> {{ request()->hasAny(['historial_q','historial_desde','historial_hasta']) ? 'No hay consultas con esos filtros.' : 'No tienes consultas médicas registradas.' }}</div>
    @else
        <div class="tabla">
            <table>
                <thead>
                    <tr><th>Fecha</th><th>Médico tratante</th><th>Diagnóstico</th><th>Tratamiento</th></tr>
                </thead>
                <tbody>
                    @foreach ($historial as $consulta)
                        <tr>
                            <td class="nowrap"><span class="fecha-hora"><span class="f-dia">{{ \Carbon\Carbon::parse($consulta->FEC_CNS)->format('d/m/Y') }}</span> <span class="f-hora">{{ \Carbon\Carbon::parse($consulta->FEC_CNS)->format('H:i') }}</span></span></td>
                            <td>
                                <div class="persona" data-ini="{{ $iniciales($consulta->NOM_EMP . ' ' . $consulta->APE_EMP) }}" style="{{ $estilo($consulta->NOM_EMP . $consulta->APE_EMP) }}"><div><strong>{{ $consulta->TIT_EMP }} {{ $consulta->NOM_EMP }} {{ $consulta->APE_EMP }}</strong>@if ($consulta->DES_ESP)<small>{{ $consulta->DES_ESP }}</small>@endif</div></div>
                            </td>
                            <td><span class="dx">{{ $consulta->DIA_CNS ?? 'No registrado' }}</span></td>
                            <td>{{ $consulta->PLA_CNS ?? 'No registrado' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

{{-- ===================== MIS RECETAS (RF011) ===================== --}}
<section class="seccion-paciente card" id="mis-recetas">
    <div class="card-cabecera">
        <h2><i class="fas fa-prescription"></i> Mis recetas médicas</h2>
    </div>

    @if ($recetas->isEmpty())
        <div class="vacio"><i class="fas fa-prescription-bottle"></i> {{ request()->hasAny(['recetas_q','recetas_desde','recetas_hasta']) ? 'No hay recetas con esos filtros.' : 'No tienes recetas médicas registradas.' }}</div>
    @else
        <div class="tabla">
            <table>
                <thead>
                    <tr><th>Fecha</th><th>Estado</th><th>Observaciones</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($recetas as $receta)
                        <tr>
                            <td class="nowrap">{{ \Carbon\Carbon::parse($receta->FEC_REC)->format('d/m/Y') }}</td>
                            <td><span class="badge estado-{{ \Illuminate\Support\Str::slug((string) $receta->EST_REC) }}">{{ $receta->EST_REC }}</span></td>
                            <td class="obs">{{ $receta->OBS_REC ?? 'Sin observaciones' }}</td>
                            <td class="derecha">
                                <a href="{{ route('paciente.recetas.pdf', $receta->COD_REC) }}" target="_blank" class="btn sm doc-pdf">
                                    <i class="fas fa-file-pdf"></i> Descargar PDF
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

{{-- ===================== MIS RESULTADOS (RF010) ===================== --}}
<section class="seccion-paciente card" id="mis-resultados">
    <div class="card-cabecera">
        <h2><i class="fas fa-vials"></i> Mis resultados de laboratorio</h2>
    </div>

    @if ($resultados->isEmpty())
        <div class="vacio"><i class="fas fa-flask"></i> {{ request()->hasAny(['resultados_q','resultados_desde','resultados_hasta']) ? 'No hay resultados con esos filtros.' : 'No tienes resultados publicados.' }}</div>
    @else
        <div class="tabla">
            <table>
                <thead>
                    <tr><th>Fecha</th><th>Examen</th><th>Resultado</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($resultados as $r)
                        <tr>
                            <td class="nowrap"><span class="fecha-hora"><span class="f-dia">{{ \Carbon\Carbon::parse($r->FEC_RES)->format('d/m/Y') }}</span> <span class="f-hora">{{ \Carbon\Carbon::parse($r->FEC_RES)->format('H:i') }}</span></span></td>
                            <td><strong class="dx">{{ $r->NOM_SRV }}</strong><br><small>Orden {{ $r->COD_ORD }}</small></td>
                            <td class="res">
                                {{ $r->DES_RES }}
                                @if ($r->CRI_RES)
                                    <span class="badge critica">Valor crítico</span>
                                @endif
                            </td>
                            <td class="derecha">
                                @if ($r->ARC_RES)
                                    <a href="{{ route('resultados.archivo', $r->COD_RES) }}" target="_blank" class="btn sm">
                                        <i class="fas fa-paperclip"></i> Informe
                                    </a>
                                @endif
                                <button type="button" class="btn sm doc-bajar" onclick="imprimirResultado(this)">
                                    <i class="fas fa-download"></i> Descargar
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

{{-- ===================== MIS PAGOS (RF013) ===================== --}}
<section class="seccion-paciente card" id="mis-pagos">
    <div class="card-cabecera">
        <h2><i class="fas fa-receipt"></i> Mis pagos</h2>
    </div>

    @if ($pagos->isEmpty())
        <div class="vacio"><i class="fas fa-wallet"></i> {{ request()->hasAny(['pagos_q','pagos_desde','pagos_hasta']) ? 'No hay pagos con esos filtros.' : 'No tienes pagos registrados.' }}</div>
    @else
        <div class="tabla">
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th><th>Cita / servicio</th><th>Tipo</th><th class="derecha">Monto (Bs)</th>
                        <th>Método</th><th>Estado</th><th>Comprobante</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pagos as $p)
                        <tr>
                            <td class="nowrap"><span class="fecha-hora"><span class="f-dia">{{ \Carbon\Carbon::parse($p->FEC_PAG)->format('d/m/Y') }}</span> <span class="f-hora">{{ \Carbon\Carbon::parse($p->FEC_PAG)->format('H:i') }}</span></span></td>
                            <td><span class="codigo">{{ $p->COD_CIT }}</span><br><small>{{ $p->NOM_SRV }}</small></td>
                            <td><span @class(['tipo-pago', 'saldo' => $p->TIP_PAG !== 'Adelanto'])>{{ $p->TIP_PAG === 'Adelanto' ? 'Anticipo' : 'Saldo' }}</span></td>
                            <td class="derecha"><strong class="monto">{{ number_format($p->MON_PAG, 2) }}</strong></td>
                            <td><span class="con-icono"><i class="fas {{ $icoMetodo($p->DES_MET) }}"></i>{{ $p->DES_MET }}</span></td>
                            <td><span class="badge estado-{{ \Illuminate\Support\Str::slug((string) $p->EST_PAG) }}">{{ $p->EST_PAG }}</span></td>
                            <td>
                                @if ($p->TIP_PAG === 'Adelanto' && !$p->COD_CAJ)
                                    <a href="{{ route('paciente.citas.comprobante', $p->COD_CIT) }}" target="_blank" class="btn sm doc-pdf">
                                        <i class="fas fa-file-pdf"></i> Ver PDF
                                    </a>
                                @else
                                    <small>Emitido en caja</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="ayuda" style="margin: 12px 0 0;">El saldo de cada cita (precio menos anticipo) se paga en caja antes de la atención (RN24).</p>
    @endif
</section>

{{-- ===================== INSUMOS DE FAMILIARES (RF016) ===================== --}}
<section class="seccion-paciente card" id="mis-insumos">
    <div class="card-cabecera">
        <h2><i class="fas fa-hand-holding-medical"></i> Insumos entregados por familiares</h2>
    </div>

    @if ($insumos->isEmpty())
        <div class="vacio"><i class="fas fa-box-open"></i> No hay insumos entregados por tus familiares.</div>
    @else
        <div class="tabla">
            <table>
                <thead>
                    <tr><th>Comprobante</th><th>Fecha</th><th>Medicamento</th><th>Cantidad</th><th>Entregado por</th></tr>
                </thead>
                <tbody>
                    @foreach ($insumos as $c)
                        <tr>
                            <td>
                                <a href="{{ route('paciente.insumos.comprobante', $c->NRO_CEN) }}" target="_blank" class="btn sm doc-pdf">
                                    <i class="fas fa-file-pdf"></i> {{ $c->NRO_CEN }}
                                </a>
                            </td>
                            <td class="nowrap"><span class="fecha-hora"><span class="f-dia">{{ \Carbon\Carbon::parse($c->FEC_CEN)->format('d/m/Y') }}</span> <span class="f-hora">{{ \Carbon\Carbon::parse($c->FEC_CEN)->format('H:i') }}</span></span></td>
                            <td>{{ $c->DES_MED }} {{ $c->DOS_INS }}</td>
                            <td>{{ $c->CAN_INS }}</td>
                            <td>{{ $c->NOM_ENT }} {{ $c->APE_ENT }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

{{-- ===================== MI PERFIL (RF014) ===================== --}}
<section class="seccion-paciente card" id="mi-perfil">
    <div class="card-cabecera">
        <h2><i class="fas fa-user-circle"></i> Mi perfil</h2>
    </div>

    @if ($paciente)
        <div class="resumen" style="max-width: 760px;">
            <div><span>Código de paciente</span><span>{{ $paciente->COD_PAC }}</span></div>
            <div><span>CI</span><span>{{ $paciente->CI_PAC }}</span></div>
            <div><span>Nombre completo</span><span>{{ $paciente->NOM_PAC }} {{ $paciente->APE_PAC }}</span></div>
            <div><span>Fecha de nacimiento</span><span>{{ \Carbon\Carbon::parse($paciente->FECNAC_PAC)->format('d/m/Y') }}</span></div>
        </div>
        <p class="ayuda" style="margin-top: -8px;">Para corregir tu nombre, CI o fecha de nacimiento acércate a recepción.</p>

        <form method="POST" action="{{ route('paciente.perfil.actualizar') }}" class="formulario ancho">
            @csrf
            <div class="fila">
                <div>
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" maxlength="8" required value="{{ old('telefono', $paciente->TEL_PAC) }}">
                </div>
                <div>
                    <label for="correo">Correo</label>
                    <input type="email" id="correo" name="correo" maxlength="60" required value="{{ old('correo', $paciente->COR_PAC) }}">
                </div>
            </div>
            <label for="estciv">Estado civil</label>
            <select id="estciv" name="estciv" required>
                @foreach (['Soltero','Casado','Divorciado','Viudo','Concubino'] as $ec)
                    <option value="{{ $ec }}" @selected(old('estciv', $paciente->ESTCIV_PAC) === $ec)>{{ $ec }}</option>
                @endforeach
            </select>
            <label for="direccion">Dirección</label>
            <input type="text" id="direccion" name="direccion" maxlength="100" required value="{{ old('direccion', $paciente->DIR_PAC) }}">
            <button type="submit" class="btn principal"><i class="fas fa-save"></i> Guardar cambios</button>
        </form>
    @else
        <div class="vacio"><i class="fas fa-user-slash"></i> Tu cuenta todavía no tiene un paciente asociado. Contacta con administración para verificar tus datos.</div>
    @endif
</section>
@endsection

@push('scripts')
<script>
    // Navegación del panel: el menú lateral muestra una sección a la vez, igual que en los demás módulos.
    (function () {
        document.documentElement.classList.add('js');
        const secciones = Array.from(document.querySelectorAll('.seccion-paciente'));
        const enlaces = document.querySelectorAll('nav a[data-seccion]');
        const ids = secciones.map(s => s.id);

        function mostrar(id) {
            if (!ids.includes(id)) id = 'inicio';
            secciones.forEach(s => s.classList.toggle('visible', s.id === id));
            // En Inicio también se ven las citas, que es lo que más usa el paciente
            if (id === 'inicio') document.getElementById('mis-citas').classList.add('visible');
            enlaces.forEach(a => a.classList.toggle('activo', a.dataset.seccion === id));
            window.scrollTo({ top: 0 });
        }

        enlaces.forEach(a => a.addEventListener('click', e => {
            e.preventDefault();
            history.replaceState(null, '', '#' + a.dataset.seccion);
            mostrar(a.dataset.seccion);
        }));
        document.querySelectorAll('[data-ir]').forEach(a => a.addEventListener('click', e => {
            e.preventDefault();
            history.replaceState(null, '', '#' + a.dataset.ir);
            mostrar(a.dataset.ir);
        }));
        window.addEventListener('hashchange', () => mostrar(location.hash.slice(1)));
        mostrar(location.hash.slice(1));
    })();

    // RF010: descarga del resultado como PDF desde el diálogo de impresión del navegador
    // Nombre ya escapado para HTML y serializado de forma segura para JavaScript
    const PACIENTE_TXT = @json(e($paciente ? $paciente->NOM_PAC . ' ' . $paciente->APE_PAC . ' (' . $paciente->COD_PAC . ')' : ''));
    function imprimirResultado(btn) {
        const fila = btn.closest('tr').cloneNode(true);
        fila.lastElementChild.remove();
        const w = window.open('', '_blank');
        w.document.write(`<html><head><title>Resultado de laboratorio | Clínica CIES</title>
            <style>body{font-family:Segoe UI,Arial,sans-serif;padding:30px;color:#0f172a}
            .cab{display:flex;align-items:center;justify-content:space-between;border-bottom:3px solid #cc783c;padding-bottom:12px;margin-bottom:18px}
            .cab img{height:60px}h2{color:#3b6449;margin:0}
            td{padding:10px;border:1px solid #cbd5e1;vertical-align:top}</style></head><body>
            <div class="cab"><img src="{{ asset('images/logo-cies.png') }}"><h2>Resultado de laboratorio</h2></div>
            <p><strong>Paciente:</strong> ${PACIENTE_TXT}</p>
            <table style="border-collapse:collapse;width:100%"><tr>${fila.innerHTML}</tr></table>
            <p style="margin-top:30px;font-size:12px;color:#64748b">Documento generado desde el portal del paciente.</p>
            </body></html>`);
        w.document.close();
        w.focus();
        setTimeout(() => w.print(), 400);
    }
</script>
@endpush
