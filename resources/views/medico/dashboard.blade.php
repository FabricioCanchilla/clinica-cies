@extends('layouts.admin')

@section('titulo', 'Mi agenda')
@section('encabezado', 'Portal Médico')

@push('head')
    @include('medico._tailwind')
<style>
    /* ===== Portal médico: presentación (solo estilos) ===== */
    .vista-medico .encabezado-pagina { margin-bottom: 22px; }
    .vista-medico .md-card { background: #fff; border: 1px solid var(--borde); border-radius: 18px; box-shadow: var(--sombra); overflow: hidden; margin-bottom: 24px; position: relative; }
    .vista-medico .md-card::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 4px; background: var(--cies); opacity: .85; }
    .vista-medico .md-cab { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; padding: 20px 24px 16px;
        border-bottom: 1px solid var(--cies-borde); background: linear-gradient(180deg, #f1f7f3 0%, #fff 100%); }
    .vista-medico .md-cab h3 { display: flex; align-items: center; gap: 12px; font-size: 18px; font-weight: 800; color: var(--titulo); margin: 0; }
    .vista-medico .md-cab h3 > i { width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; font-size: 16px; margin: 0;
        background: var(--cies); color: #fff !important; box-shadow: 0 6px 14px -8px var(--cies); }
    .vista-medico .md-cuerpo { padding: 18px 24px 22px; }
    .vista-medico .md-cuerpo .tabla-herr { background: #f7faf8; border: 1px solid var(--cies-borde); border-radius: 14px; padding: 12px 14px; }

    /* Citas de hoy */
    .vista-medico .md-tabla { width: 100%; border: 1px solid var(--cies-borde); border-radius: 14px; border-collapse: separate; border-spacing: 0; overflow: hidden; font-size: 14px; }
    .vista-medico .md-tabla thead tr { border: 0; }
    .vista-medico .md-tabla th { background: linear-gradient(180deg, #e9f3ec, #e2eee6); color: var(--cies-dark); font-size: 11.5px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; padding: 12px 14px !important; border-bottom: 1px solid var(--cies-borde); }
    .vista-medico .md-tabla td { padding: 12px 14px !important; border-bottom: 1px solid #edf2ef; vertical-align: middle; }
    .vista-medico .md-tabla tbody tr:last-child td { border-bottom: 0; }
    .vista-medico .md-tabla tbody tr:nth-child(even) td { background: #fafcfb; }
    .vista-medico .md-tabla tbody tr:hover td { background: #f1f8f3; }
    .vista-medico .md-tabla tbody tr:hover td:first-child { box-shadow: inset 3px 0 0 var(--naranja); }
    .vista-medico .md-hora { display: inline-flex; align-items: center; gap: 7px; font-weight: 800; color: var(--cies-prof); font-variant-numeric: tabular-nums; white-space: nowrap; }
    .vista-medico .md-hora::before { content: "\f017"; font-family: 'Font Awesome 6 Free'; font-weight: 400; font-size: 12px; color: var(--tenue); }
    .vista-medico .md-tabla .persona { gap: 10px; }
    .vista-medico .md-tabla .persona::before { width: 32px; height: 32px; font-size: 11.5px; }
    .vista-medico .md-tabla .persona strong { font-weight: 600; }
    .vista-medico .md-tabla .persona .md-ci { display: block; font-size: 12px; color: var(--suave); margin-top: 1px; }
    .vista-medico .md-serv { color: var(--texto); }
    .vista-medico .md-serv small { display: block; color: var(--suave); font-size: 12px; }
    .vista-medico .md-tabla .badge { font-size: 11px; }
    .vista-medico a.md-atender { display: inline-flex; align-items: center; gap: 6px; background: var(--cies-dark) !important; color: #fff !important; border: 1px solid var(--cies-prof);
        border-radius: 9px; padding: 7px 12px !important; font-size: 12.5px; font-weight: 700; text-decoration: none; box-shadow: 0 2px 8px rgba(47,90,64,.25); }
    .vista-medico a.md-atender:hover { background: var(--cies-prof) !important; }
    .vista-medico .md-vacio { padding: 26px 10px; display: flex; flex-direction: column; align-items: center; gap: 10px; color: var(--suave); font-size: 14px; }
    .vista-medico .md-vacio i { width: 50px; height: 50px; border-radius: 50%; display: grid; place-items: center; font-size: 20px; background: var(--cies-bg); color: var(--cies); }

    /* Indicadores */
    .vista-medico .md-panel .kpis { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    @media (max-width: 1100px) { .vista-medico .md-panel .kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

    /* Calendario */
    #agenda.md-cal { border-radius: 18px !important; box-shadow: var(--sombra) !important; border: 1px solid var(--cies-borde) !important; position: relative; }
    #agenda.md-cal::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 4px; background: var(--naranja); opacity: .85; z-index: 1; }
    #agenda .cal-barra { display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap; padding: 20px 24px 16px !important;
        background: linear-gradient(180deg, #fbf3ec 0%, #fff 100%) !important; border-bottom: 1px solid #f0dccb !important; }
    #agenda .cal-izq { display: flex; align-items: center; gap: 16px; }
    #agenda .cal-nav { display: flex; align-items: center; gap: 2px; background: #fff !important; border: 1px solid var(--cies-borde); border-radius: 12px; padding: 4px; box-shadow: 0 1px 2px rgba(31,42,36,.05); }
    #agenda .cal-nav button { width: 34px; height: 34px; border-radius: 9px; display: grid; place-items: center; color: var(--cies-dark) !important; }
    #agenda .cal-nav button.cal-hoy { width: auto; padding: 0 14px; font-weight: 800; font-size: 13.5px; }
    #agenda .cal-nav button:hover { background: var(--cies-bg) !important; box-shadow: none !important; }
    #agenda .cal-titulo { display: flex; align-items: center; gap: 10px; font-size: 21px !important; font-weight: 800; color: var(--titulo); margin: 0; letter-spacing: -.01em; }
    #agenda .cal-titulo::before { content: "\f073"; font-family: 'Font Awesome 6 Free'; font-weight: 900; width: 36px; height: 36px; border-radius: 10px; display: grid; place-items: center;
        font-size: 15px; background: var(--naranja); color: #fff; box-shadow: 0 6px 14px -8px var(--naranja); }
    #agenda .cal-filtros { display: flex; align-items: center; gap: 10px; }
    #agenda .cal-filtros input, #agenda .cal-filtros select { height: 40px; padding: 0 12px !important; border: 1.5px solid var(--borde-input) !important; border-radius: 10px !important; background: #fff; font-size: 14px; color: var(--texto); }
    #agenda .cal-filtros input { min-width: 230px; padding-left: 36px !important; background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512' width='14' height='14'%3E%3Cpath fill='%238a948f' d='M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z'/%3E%3C/svg%3E") no-repeat 12px center; }
    #agenda .cal-filtros input:focus, #agenda .cal-filtros select:focus { outline: none; border-color: var(--cies) !important; box-shadow: 0 0 0 3px var(--foco); }
    #agenda .cal-semana { display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px; text-align: center; padding: 12px 12px 4px !important; background: #f4f7f5 !important; border-bottom: 0 !important;
        font-size: 11.5px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: var(--cies-dark) !important; }
    #agenda .cal-semana div:nth-child(n+6) { color: var(--naranja-dark); }
    #agenda .cal-grilla { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 8px !important; padding: 10px 12px 14px; background: #f4f7f5 !important; }
    #agenda .cal-dia { position: relative; background: #fff !important; min-height: 136px; padding: 10px 10px 10px !important; display: flex; flex-direction: column;
        border: 1px solid #e3e9e5 !important; border-radius: 14px; transition: transform .15s, box-shadow .15s, border-color .15s; }
    #agenda .cal-grilla > .cal-dia:nth-child(7n+6), #agenda .cal-grilla > .cal-dia:nth-child(7n) { background: #fffbf7 !important; border-color: #f1e3d6 !important; }
    #agenda .cal-dia:hover { transform: translateY(-2px); border-color: var(--cies-borde) !important; box-shadow: 0 12px 22px -16px rgba(31,42,36,.45); }
    #agenda .cal-grilla > .cal-dia.opacity-40 { opacity: 1 !important; background: transparent !important; border: 1px dashed #dbe3de !important; box-shadow: none; transform: none; cursor: default; }
    #agenda .cal-dia.opacity-40 .cal-num { color: #b5bfba !important; }
    #agenda .cal-dia.opacity-40 .cal-cita, #agenda .cal-dia.opacity-40 .cal-mas { opacity: .5; }
    #agenda .cal-num { width: 30px !important; height: 30px !important; font-size: 14px !important; font-weight: 800 !important; color: #2c3832; border-radius: 9px !important; display: grid !important; place-items: center; }
    #agenda .cal-num.bg-cies { background: var(--cies-dark) !important; color: #fff !important; box-shadow: 0 6px 12px -6px rgba(47,90,64,.7) !important; }
    #agenda .cal-dia:has(.cal-num.bg-cies) { border: 2px solid var(--cies) !important; background: linear-gradient(180deg, #eef6f1 0%, #fff 60%) !important; box-shadow: 0 10px 22px -16px rgba(47,90,64,.6); }
    #agenda .cal-dia:has(.cal-num.bg-cies)::after { content: "HOY"; position: absolute; top: 15px; left: 46px; font-size: 10px; font-weight: 800; letter-spacing: .12em; color: var(--cies-dark); }
    #agenda .cal-mas { font-size: 10.5px !important; font-weight: 800 !important; color: var(--naranja-dark) !important; background: var(--naranja-bg) !important; border: 1px solid #f0d3bb;
        padding: 3px 8px !important; border-radius: 999px; box-shadow: none !important; }
    #agenda .cal-mas::after { content: " más"; font-weight: 700; }
    #agenda .cal-cita { display: flex; align-items: center; gap: 6px; font-size: 11px !important; line-height: 1.25 !important; padding: 4px 8px 4px 7px !important; border-radius: 8px !important;
        border: 0 !important; box-shadow: none !important; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    #agenda .cal-cita::before { content: ""; flex-shrink: 0; width: 7px; height: 7px; border-radius: 50%; background: var(--e, #4c7d5f); }
    #agenda .cal-cita > span { overflow: hidden; text-overflow: ellipsis; }
    #agenda .cal-cita .font-bold { flex-shrink: 0; font-variant-numeric: tabular-nums; font-weight: 800; }
    #agenda .cal-dia:not(.opacity-40):hover .cal-cita { filter: saturate(1.1); }

    /* Colores por estado (calendario y ventana del día), dentro de la paleta */
    #agenda .estado-confirmada { --e: #4c7d5f; background: #edf5f0; color: #25603d; border-color: #4c7d5f !important; }
    #agenda .estado-atendida { --e: #3f8a7a; background: #e8f3ef; color: #1f5f52; border-color: #3f8a7a !important; }
    #agenda .estado-en-consulta { --e: #86a873; background: #f1f6ea; color: #4b6a2c; border-color: #86a873 !important; }
    #agenda .estado-en-espera { --e: #d9895b; background: #fcf1e8; color: #8a4a1d; border-color: #d9895b !important; }
    #agenda .estado-pendiente-de-pago { --e: #e0a93b; background: #fcf5e6; color: #7a5a12; border-color: #e0a93b !important; }
    #agenda .estado-no-asistio { --e: #a65a2c; background: #f8ece4; color: #7f3f1a; border-color: #a65a2c !important; }
    #agenda .estado-cancelada { --e: #c0504d; background: #fdf0ef; color: #a3302b; border-color: #c0504d !important; text-decoration-color: rgba(163,48,43,.4); }
    #agenda .estado-expirada { --e: #9aa5a0; background: #f3f5f4; color: #66736c; border-color: #9aa5a0 !important; }
    #agenda .cal-leyenda { display: flex; flex-wrap: wrap; gap: 8px 18px; padding: 14px 24px 16px; border-top: 1px solid var(--cies-borde); background: #fbfcfb; font-size: 12.5px; color: var(--suave); }
    #agenda .cal-leyenda span { display: inline-flex; align-items: center; gap: 7px; }
    #agenda .cal-leyenda i { width: 10px; height: 10px; border-radius: 50%; display: inline-block; background: var(--e) !important; }

    /* Ventana con las citas del día */
    #agenda .cal-modal-cab { background: linear-gradient(180deg, #f1f7f3, #fff) !important; border-bottom-color: var(--cies-borde) !important; }
    #agenda .cal-modal-cab h3 { display: flex; align-items: center; gap: 10px; color: var(--titulo) !important; }
    #agenda .cal-modal-cab h3::before { content: "\f783"; font-family: 'Font Awesome 6 Free'; font-weight: 900; width: 32px; height: 32px; border-radius: 9px; display: grid; place-items: center; font-size: 13px; background: var(--cies); color: #fff; }
    #agenda .cal-item { border-color: #e3e9e5 !important; border-left: 4px solid var(--cies-borde) !important; border-radius: 12px !important; }
    #agenda .cal-item:hover { border-color: var(--cies-borde) !important; border-left-color: var(--cies) !important; box-shadow: 0 10px 20px -14px rgba(31,42,36,.4) !important; }
    #agenda .cal-item-hora { background: var(--cies-bg) !important; color: var(--cies-prof) !important; border-color: var(--cies-borde) !important; }
</style>
@endpush

@section('contenido')
<div class="vista-medico">
            
            @php
                // Solo presentación: avatar con iniciales del paciente
                $tonos = [['#2F5A40','#E3EFE7'],['#8A4A1D','#FBEFE5'],['#1E6E64','#E1F3F0'],['#7A5A12','#FBF3E0'],['#4B6A2C','#EEF4E6'],['#7F3F1A','#F6E6DC']];
                $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
                $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
            @endphp
            <div class="encabezado-pagina">
                <div class="enc-ico"><i class="fas fa-user-doctor"></i></div>
                <div class="enc-txt">
                    <h1>Mi Agenda</h1>
                    <p class="sub">Gestione sus citas y consultas del mes.</p>
                </div>
            </div>

            <!-- RF021: programación del día -->
            <div id="citas-hoy" data-vivo class="md-card">
                <div class="md-cab">
                <h3><i class="fas fa-calendar-day"></i> Citas de hoy ({{ \Carbon\Carbon::today()->format('d/m/Y') }})</h3>
                </div>
                <div class="md-cuerpo">
                @if ($hoy->isEmpty())
                    <div class="md-vacio"><i class="fas fa-mug-hot"></i>No tiene citas programadas para hoy.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm md-tabla">
                            <thead>
                                <tr class="text-left text-xs uppercase tracking-wide text-slate-500 border-b border-borderlight">
                                    <th class="py-2 pr-3">Hora</th><th class="py-2 pr-3">Paciente</th><th class="py-2 pr-3">Motivo</th><th class="py-2 pr-3">Servicio</th><th class="py-2 pr-3">Estado</th><th class="py-2"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hoy as $c)
                                    <tr class="border-b border-slate-100">
                                        <td class="py-2 pr-3 font-bold"><span class="md-hora">{{ $c['hora'] }}</span></td>
                                        <td class="py-2 pr-3"><div class="persona" data-ini="{{ $iniciales($c['paciente']) }}" style="{{ $estilo($c['paciente']) }}"><div><strong>{{ $c['paciente'] }}</strong> <span class="text-xs text-slate-400 md-ci">CI {{ $c['ci'] }}</span></div></div></td>
                                        <td class="py-2 pr-3">{{ $c['motivo'] }}</td>
                                        <td class="py-2 pr-3 md-serv">{{ $c['servicio'] }} · {{ $c['consultorio'] }}</td>
                                        <td class="py-2"><span class="badge estado-{{ \Illuminate\Support\Str::slug($c['estado']) }} text-[11px] px-2.5 py-1 rounded-full font-bold">{{ $c['estado'] }}</span></td>
                                        <td class="py-2">
                                            @if (in_array($c['estado'], \App\Http\Controllers\Medico\AtencionController::ATENDIBLES, true))
                                                <a href="{{ route('medico.atender', $c['codigo']) }}" class="bg-cies text-white text-xs font-bold px-3 py-1.5 rounded-lg whitespace-nowrap md-atender">
                                                    <i class="fas fa-stethoscope"></i> Atender
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                </div>
            </div>

            <div class="mb-6 md-panel">
            @php
                $panel = app(\App\Services\IndicadoresRolService::class)->medico(auth()->user()->COD_EMP);
                // Solo presentación: colores de los gráficos con la paleta de la clínica (los datos no cambian).
                $coloresEstado = ['Atendida' => '#3F8A7A', 'Confirmada' => '#4C7D5F', 'En espera' => '#D9895B', 'En consulta' => '#86A873',
                    'Pendiente de pago' => '#E0A93B', 'No asistió' => '#A65A2C', 'No asistio' => '#A65A2C', 'Cancelada' => '#C0504D', 'Expirada' => '#9AA5A0'];
                $tono = function ($v, $max) {
                    $t = $max > 0 ? $v / $max : 0; $a = [168, 197, 178]; $b = [47, 90, 64];
                    return sprintf('#%02x%02x%02x', ...array_map(fn ($x, $y) => (int) round($x + ($y - $x) * $t), $a, $b));
                };
                foreach ($panel['graficos'] as $i => $gr) {
                    if ($gr['id'] === 'md-mes' && !empty($gr['etiquetas'])) {
                        $panel['graficos'][$i]['op']['colores'] = array_map(fn ($e) => $coloresEstado[$e] ?? '#9AA5A0', $gr['etiquetas']);
                    } elseif (in_array($gr['id'], ['md-dx', 'md-sem'], true) && !empty($gr['series'])) {
                        $vals = array_values($gr['series'])[0];
                        $maxV = $vals ? max($vals) : 0;
                        $panel['graficos'][$i]['op']['colores'] = array_map(fn ($v) => $gr['id'] === 'md-sem' ? ($maxV > 0 && $v == $maxV ? '#CC783C' : '#7FA58C') : $tono($v, $maxV), $vals);
                    }
                }
            @endphp
    <h2 class="seccion"><i class="fas fa-chart-column"></i> Mis indicadores</h2>
    @include('partials.panel-graficos', ['panel' => $panel])
            </div>

            <!-- Calendario -->
            <div id="agenda" x-data="calendarioApp({{ json_encode($citas) }})" class="bg-white rounded-2xl shadow-sm border border-borderlight overflow-hidden flex flex-col mb-8 md-cal">
                
                <!-- Controles del Calendario -->
                <div class="p-5 border-b border-borderlight flex justify-between items-center bg-white cal-barra">
                    <div class="flex items-center gap-4 cal-izq">
                        <div class="flex items-center bg-slate-100 rounded-lg p-1 cal-nav">
                            <button @click="cambiarMes(-1)" class="w-8 h-8 flex items-center justify-center rounded-md hover:bg-white hover:shadow-sm text-slate-600 transition"><i class="fas fa-chevron-left"></i></button>
                            <button @click="irHoy()" class="px-4 py-1 text-sm font-semibold text-slate-700 hover:text-cies transition cal-hoy">Hoy</button>
                            <button @click="cambiarMes(1)" class="w-8 h-8 flex items-center justify-center rounded-md hover:bg-white hover:shadow-sm text-slate-600 transition"><i class="fas fa-chevron-right"></i></button>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 capitalize cal-titulo" x-text="nombreMes"></h3>
                    </div>
                    <div class="flex items-center gap-2 cal-filtros">
                        <input type="text" x-model="buscar" placeholder="Paciente o CI"
                               class="text-sm border border-slate-300 rounded-lg px-3 py-1.5 focus:outline-none focus:border-cies">
                        <select x-model="estado" class="text-sm border border-slate-300 rounded-lg px-2 py-1.5 focus:outline-none focus:border-cies">
                            <option value="">Todos los estados</option>
                            @foreach ($estados as $e)
                                <option value="{{ $e }}">{{ $e }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Cabecera de Días -->
                <div class="grid grid-cols-7 border-b border-borderlight bg-slate-50 text-center py-3 text-xs font-bold text-slate-500 uppercase tracking-wider cal-semana">
                    <div>Lun</div><div>Mar</div><div>Mié</div><div>Jue</div><div>Vie</div><div>Sáb</div><div>Dom</div>
                </div>

                <!-- Días del Mes - ELIMINADO flex-1 PARA QUE CREZCA -->
                <div class="grid grid-cols-7 bg-slate-200 gap-px cal-grilla">
                    <template x-for="(dia, index) in diasDelMes" :key="index">
                        <!-- Celda del día (Aseguramos una altura mínima para que no se aplasten) -->
                        <div class="bg-white p-2 min-h-[110px] flex flex-col hover:bg-slate-50 transition cursor-pointer group cal-dia"
                             :class="{'opacity-40 bg-slate-50': !dia.esDelMes}"
                             @click="abrirDia(dia)">
                            
                            <!-- Número de día -->
                            <div class="flex justify-between items-start mb-1">
                                <span class="text-sm font-bold w-7 h-7 flex items-center justify-center rounded-full transition cal-num"
                                      :class="dia.esHoy ? 'bg-cies text-white shadow-md shadow-emerald-200' : 'text-slate-700 group-hover:text-cies group-hover:bg-emerald-50'"
                                      x-text="dia.numero"></span>
                                
                                <!-- Badge si hay muchas citas -->
                                <span x-show="citasPorDia(dia.fecha).length > 3" class="text-[10px] font-bold text-white bg-cies px-1.5 py-0.5 rounded-full shadow-sm cal-mas" x-text="'+' + (citasPorDia(dia.fecha).length - 3)"></span>
                            </div>

                            <!-- Vista previa de Citas (Máximo 3) -->
                            <div class="flex flex-col gap-1.5 overflow-hidden mt-1">
                                <template x-for="(cita, cIndex) in citasPorDia(dia.fecha).slice(0, 3)" :key="cIndex">
                                    <div class="text-[10px] leading-tight px-2 py-1 rounded-md truncate border-l-2 shadow-sm cal-cita"
                                         :class="claseEstado(cita.estado)">
                                        <span class="font-bold" x-text="cita.hora"></span> - <span x-text="cita.paciente"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="cal-leyenda">
                    <span><i class="estado-confirmada"></i>Confirmada</span>
                    <span><i class="estado-pendiente-de-pago"></i>Pendiente de pago</span>
                    <span><i class="estado-en-espera"></i>En espera</span>
                    <span><i class="estado-en-consulta"></i>En consulta</span>
                    <span><i class="estado-atendida"></i>Atendida</span>
                    <span><i class="estado-no-asistio"></i>No asistió</span>
                    <span><i class="estado-cancelada"></i>Cancelada</span>
                    <span><i class="estado-expirada"></i>Expirada</span>
                </div>

                <!-- Modal / Panel lateral para ver todas las citas del día -->
                <div x-show="diaSeleccionado" 
                     class="fixed inset-0 bg-slate-900/40 z-50 flex items-center justify-center backdrop-blur-sm p-4"
                     x-transition.opacity
                     style="display: none;">
                    
                    <div class="bg-white border border-borderlight rounded-2xl shadow-2xl w-full max-w-md overflow-hidden flex flex-col max-h-[85vh]"
                         @click.away="diaSeleccionado = null">
                        
                        <!-- Header Modal -->
                        <div class="p-5 border-b border-borderlight flex justify-between items-center bg-slate-50 cal-modal-cab">
                            <h3 class="text-lg font-bold text-slate-800">
                                Citas del <span x-text="diaSeleccionado?.numero"></span> de <span x-text="nombreMes"></span>
                            </h3>
                            <button @click="diaSeleccionado = null" class="text-slate-400 hover:text-slate-700 bg-white hover:bg-slate-100 rounded-full w-8 h-8 flex items-center justify-center transition shadow-sm border border-slate-200"><i class="fas fa-times"></i></button>
                        </div>

                        <!-- Lista completa de citas -->
                        <div class="p-5 overflow-y-auto flex flex-col gap-3 bg-white">
                            <template x-if="citasPorDia(diaSeleccionado?.fecha).length === 0">
                                <div class="text-center py-8">
                                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 mb-3 text-slate-400">
                                        <i class="fas fa-calendar-times text-xl"></i>
                                    </div>
                                    <p class="text-slate-500 font-medium text-sm">No hay citas programadas.</p>
                                </div>
                            </template>

                            <template x-for="(cita, index) in citasPorDia(diaSeleccionado?.fecha)" :key="index">
                                <div class="bg-white border border-slate-200 p-4 rounded-xl flex items-start gap-4 hover:border-cies hover:shadow-md transition group cal-item">
                                    <div class="bg-slate-50 text-slate-700 border border-slate-200 px-3 py-2 rounded-lg text-sm font-bold text-center w-16 shadow-sm cal-item-hora">
                                        <span x-text="cita.hora"></span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="text-base font-bold text-slate-900"><span x-text="cita.paciente"></span> <span class="text-xs font-normal text-slate-400" x-text="'CI ' + cita.ci"></span></h4>
                                        <p class="text-sm text-slate-500 mt-0.5" x-text="cita.motivo"></p>
                                        
                                        <div class="mt-3 flex items-center justify-between">
                                            <span class="text-[11px] px-2.5 py-1 rounded-full font-bold uppercase tracking-wide"
                                                  :class="claseEstado(cita.estado)" x-text="cita.estado"></span>
                                            <span class="text-xs text-slate-400" x-text="cita.servicio + ' · ' + cita.consultorio"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

            </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('calendarioApp', (citas) => ({
                citas: citas,
                buscar: '',
                estado: '',
                mesActual: new Date().getMonth(),
                anioActual: new Date().getFullYear(),
                diaSeleccionado: null,

                get nombreMes() {
                    const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                    return `${meses[this.mesActual]} ${this.anioActual}`;
                },

                get diasDelMes() {
                    const primerDia = new Date(this.anioActual, this.mesActual, 1);
                    const ultimoDia = new Date(this.anioActual, this.mesActual + 1, 0);
                    
                    let diaSemanaInicio = primerDia.getDay() === 0 ? 6 : primerDia.getDay() - 1;
                    
                    let dias = [];
                    
                    const iso = (d) => d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');

                    for (let i = diaSemanaInicio - 1; i >= 0; i--) {
                        const d = new Date(this.anioActual, this.mesActual, 0 - i);
                        dias.push({ numero: d.getDate(), fecha: iso(d), esDelMes: false, esHoy: false });
                    }
                    
                    const hoy = new Date();
                    for (let i = 1; i <= ultimoDia.getDate(); i++) {
                        const d = new Date(this.anioActual, this.mesActual, i);
                        let esHoy = (i === hoy.getDate() && this.mesActual === hoy.getMonth() && this.anioActual === hoy.getFullYear());
                        dias.push({ numero: i, fecha: iso(d), esDelMes: true, esHoy: esHoy });
                    }
                    
                    const diasRestantes = 42 - dias.length;
                    for (let i = 1; i <= diasRestantes; i++) {
                        const d = new Date(this.anioActual, this.mesActual + 1, i);
                        dias.push({ numero: i, fecha: iso(d), esDelMes: false, esHoy: false });
                    }
                    
                    return dias;
                },

                citasPorDia(fecha) {
                    if (!fecha) return [];
                    const b = this.buscar.trim().toLowerCase();
                    return this.citas.filter(c => c.fecha === fecha
                        && (this.estado === '' || c.estado === this.estado)
                        && (b === '' || c.paciente.toLowerCase().includes(b) || String(c.ci).startsWith(b)));
                },

                claseEstado(estado) {
                    return 'estado-' + estado.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/\s+/g, '-');
                },

                cambiarMes(delta) {
                    this.mesActual += delta;
                    if (this.mesActual > 11) { this.mesActual = 0; this.anioActual++; }
                    if (this.mesActual < 0) { this.mesActual = 11; this.anioActual--; }
                },

                irHoy() {
                    const hoy = new Date();
                    this.mesActual = hoy.getMonth();
                    this.anioActual = hoy.getFullYear();
                },

                abrirDia(dia) {
                    if (!dia.esDelMes) return;
                    this.diaSeleccionado = dia;
                }
            }))
        })
    </script>
@endpush
