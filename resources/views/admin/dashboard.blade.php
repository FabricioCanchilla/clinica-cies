@extends('layouts.admin')

@section('titulo', 'Dashboard')

@php
    $bs = fn ($n) => 'Bs ' . number_format((float) $n, 2, '.', ',');
    $variacion = function ($actual, $anterior) {
        if (!$anterior) return null;
        return round(($actual - $anterior) * 100 / $anterior, 1);
    };
    $vAt = $variacion($kpi['vsAtendidas'], $kpiAnterior['atendidas']);
    $vIng = $variacion($kpi['vsIngresos'], $kpiAnterior['ingresos']);
    $topMes = $espPorMes['ganadoras'] ? end($espPorMes['ganadoras']) : null;
@endphp

@section('contenido')
    @include('partials.graficos')

    {{-- Estilos propios de esta vista (prefijo dx- para no chocar con partials.graficos) --}}
    <style>
        .dx-sin-margen { margin-bottom: 0; }
        .dx-suave { color: var(--suave); }
        .dx-seccion { margin: 8px 0 14px; font-size: 13px; font-weight: 700; color: var(--suave); }
        .dx-cabecera { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; }
        .dx-cabecera h1 { margin-bottom: 2px; }
        .dx-var { display: inline-flex; align-items: center; gap: 4px; }
        .dx-doble { display: grid; grid-template-columns: 1fr 1.3fr; gap: 10px; }
        .dx-chip-fila { text-align: center; font-size: 12px; }
        .dx-chip-fila small { color: var(--suave); }
        .dx-pie { margin: 10px 0 0; }
        .dx-bloque { margin-bottom: 24px; }
        .dx-icono-titulo { color: var(--cies); margin-right: 6px; }
        .dx-registros td { padding: 10px 12px; }
        .dx-registros td:first-child { color: var(--suave); }
        .dx-tabla-meses th { text-align: center; }
        a.btn:focus-visible, canvas:focus-visible { outline: 3px solid rgba(16,185,129,.45); outline-offset: 2px; }
        @media (max-width: 640px) {
            .dx-doble { grid-template-columns: 1fr; }
            .dx-cabecera .btn { width: 100%; text-align: center; }
        }
    </style>

    <header class="dx-cabecera">
        <div>
            <h1>Dashboard</h1>
            <p class="sub dx-sin-margen">Clínica CIES La Paz · {{ ucfirst($mes['etiqueta']) }}</p>
        </div>
        <a href="{{ route('admin.reportes') }}" class="btn principal no-imprimir">
            <i class="fas fa-chart-pie" aria-hidden="true"></i> Ver reportes detallados
        </a>
    </header>

    {{-- Indicadores del mes --}}
    <section aria-labelledby="t-kpis">
        <h2 id="t-kpis" class="dx-seccion">Resumen del mes</h2>

        <div class="kpis">
            <article class="kpi">
                <i class="fas fa-user-check ico" aria-hidden="true"></i>
                <div class="v">{{ number_format($kpi['atendidas']) }}</div>
                <div class="t">Atenciones este mes</div>
                @if ($vAt !== null)
                    <div class="d {{ $vAt >= 0 ? 'sube' : 'baja' }}">
                        <span class="dx-var">
                            <i class="fas fa-arrow-{{ $vAt >= 0 ? 'up' : 'down' }}" aria-hidden="true"></i>
                            {{ abs($vAt) }} % <span class="sr-only">{{ $vAt >= 0 ? 'más' : 'menos' }}</span> vs. el mismo tramo del mes anterior
                        </span>
                    </div>
                @endif
            </article>

            <article class="kpi">
                <i class="fas fa-users ico" aria-hidden="true"></i>
                <div class="v">{{ number_format($kpi['pacientes']) }}</div>
                <div class="t">Pacientes atendidos este mes</div>
                <div class="d dx-suave">{{ $kpi['nuevos'] }} vinieron por primera vez</div>
            </article>

            <article class="kpi">
                <i class="fas fa-sack-dollar ico" aria-hidden="true"></i>
                <div class="v">{{ $bs($kpi['ingresos']) }}</div>
                <div class="t">Ingresos confirmados del mes</div>
                @if ($vIng !== null)
                    <div class="d {{ $vIng >= 0 ? 'sube' : 'baja' }}">
                        <span class="dx-var">
                            <i class="fas fa-arrow-{{ $vIng >= 0 ? 'up' : 'down' }}" aria-hidden="true"></i>
                            {{ abs($vIng) }} % <span class="sr-only">{{ $vIng >= 0 ? 'más' : 'menos' }}</span> vs. el mismo tramo del mes anterior
                        </span>
                    </div>
                @endif
            </article>

            <article class="kpi">
                <i class="fas fa-calendar-xmark ico" aria-hidden="true"></i>
                <div class="v">{{ $kpi['asistencia'] !== null ? $kpi['asistencia'] . ' %' : '—' }}</div>
                <div class="t">Asistencia a las citas</div>
                <div class="d dx-suave">{{ $kpi['noAsistio'] }} inasistencias · {{ $kpi['canceladas'] }} cancelaciones</div>
            </article>

            <article class="kpi">
                <i class="fas fa-stethoscope ico" aria-hidden="true"></i>
                <div class="v" style="font-size:19px;">{{ $topMes['especialidad'] ?? '—' }}</div>
                <div class="t">Especialidad más frecuentada del mes</div>
                @if ($topMes)
                    <div class="d dx-suave">{{ $topMes['atenciones'] }} atenciones ({{ $topMes['porcentaje'] }} %)</div>
                @endif
            </article>

            <article class="kpi">
                <i class="fas fa-bed ico" aria-hidden="true"></i>
                <div class="v">{{ $camas['ocupacion'] }} %</div>
                <div class="t">Ocupación de camas ahora</div>
                <div class="d dx-suave">
                    {{ $camas['estados']['Disponible'] }} libres · {{ $camas['estados']['Limpieza'] }} fuera de servicio por limpieza
                    @if ($camas['limpieza']['pendientes'] > 0)
                        <br>{{ $camas['limpieza']['pendientes'] }} tarea(s) de limpieza abiertas
                    @endif
                </div>
            </article>
        </div>
    </section>

    {{-- Gráficos --}}
    <section aria-labelledby="t-graficos">
        <h2 id="t-graficos" class="dx-seccion">Actividad y tendencias</h2>

        <div class="graficos">
            <article class="card ancho-total">
                <h3><i class="fas fa-chart-line dx-icono-titulo" aria-hidden="true"></i>Atenciones de los últimos 30 días</h3>
                <p class="nota">Pacientes atendidos por día frente a las citas que se agendaron.</p>
                <div class="lienzo"><canvas id="g-serie" role="img" aria-label="Línea de pacientes atendidos y citas agendadas por día, últimos 30 días"></canvas></div>
            </article>

            <article class="card">
                <h3><i class="fas fa-ranking-star dx-icono-titulo" aria-hidden="true"></i>Pacientes que más visitan la clínica</h3>
                <p class="nota">Visitas atendidas en los últimos 12 meses.</p>
                <div class="lienzo alto"><canvas id="g-top" role="img" aria-label="Barras con los pacientes que más visitan la clínica"></canvas></div>
            </article>

            <article class="card">
                <h3><i class="fas fa-stethoscope dx-icono-titulo" aria-hidden="true"></i>Atenciones por especialidad · este mes</h3>
                <p class="nota">Cuántas consultas atendió cada especialidad.</p>
                <div class="lienzo alto"><canvas id="g-esp" role="img" aria-label="Barras de atenciones por especialidad este mes"></canvas></div>
            </article>

            <article class="card ancho-total">
                <h3><i class="fas fa-calendar-alt dx-icono-titulo" aria-hidden="true"></i>Especialidad más frecuentada cada mes</h3>
                <p class="nota">Atenciones por especialidad en los últimos 12 meses (las 6 más concurridas; el resto en «Otras»).</p>
                <div class="lienzo alto"><canvas id="g-espmes" role="img" aria-label="Barras apiladas de atenciones por especialidad en los últimos 12 meses"></canvas></div>
                <div class="tabla" style="margin-top: 14px;">
                    <table class="dx-tabla-meses">
                        <caption class="sr-only">Especialidad ganadora de cada mes</caption>
                        <thead>
                            <tr>@foreach ($espPorMes['ganadoras'] as $g)<th scope="col">{{ $g['mes'] }}</th>@endforeach</tr>
                        </thead>
                        <tbody>
                            <tr>@foreach ($espPorMes['ganadoras'] as $g)
                                <td class="dx-chip-fila"><strong>{{ $g['especialidad'] }}</strong><br><small>{{ $g['atenciones'] }} at.</small></td>
                            @endforeach</tr>
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="card">
                <h3><i class="fas fa-user-doctor dx-icono-titulo" aria-hidden="true"></i>Pacientes atendidos por médico · este mes</h3>
                <p class="nota">Pacientes distintos y total de atenciones de cada médico.</p>
                <div class="lienzo alto"><canvas id="g-medico" role="img" aria-label="Barras de pacientes distintos y atenciones por médico"></canvas></div>
            </article>

            <article class="card">
                <h3><i class="fas fa-circle-half-stroke dx-icono-titulo" aria-hidden="true"></i>Estado de las citas · este mes</h3>
                <p class="nota">Atendidas, por atender, inasistencias y cancelaciones.</p>
                <div class="lienzo"><canvas id="g-estados" role="img" aria-label="Dona con el estado de las citas del mes"></canvas></div>
            </article>

            <article class="card">
                <h3><i class="fas fa-sack-dollar dx-icono-titulo" aria-hidden="true"></i>Ingresos de los últimos 12 meses</h3>
                <p class="nota">Anticipos y saldos confirmados.</p>
                <div class="lienzo"><canvas id="g-ingresos" role="img" aria-label="Barras de ingresos de los últimos 12 meses"></canvas></div>
            </article>

            <article class="card">
                <h3><i class="fas fa-people-group dx-icono-titulo" aria-hidden="true"></i>¿Quiénes nos visitan?</h3>
                <p class="nota">Pacientes atendidos en los últimos 12 meses, por sexo y edad.</p>
                <div class="dx-doble">
                    <div class="lienzo bajo"><canvas id="g-sexo" role="img" aria-label="Dona de pacientes por sexo"></canvas></div>
                    <div class="lienzo bajo"><canvas id="g-edad" role="img" aria-label="Barras de pacientes por rango de edad"></canvas></div>
                </div>
            </article>

            <article class="card">
                <h3><i class="fas fa-bed dx-icono-titulo" aria-hidden="true"></i>Camas de internación</h3>
                <p class="nota">Estado actual de las {{ $camas['total'] }} camas.</p>
                <div class="lienzo bajo"><canvas id="g-camas" role="img" aria-label="Dona con el estado actual de las camas"></canvas></div>
                <p class="nota dx-pie">
                    Limpiezas pendientes: <strong>{{ $camas['limpieza']['pendientes'] }}</strong>
                    ({{ $camas['limpieza']['terminales'] }} desinfección terminal)
                    @if ($camas['limpieza']['promedio'] !== null)
                        · Tiempo medio hasta liberar una cama: <strong>{{ $camas['limpieza']['promedio'] }} min</strong>
                    @endif
                </p>
            </article>

            <article class="card">
                <h3><i class="fas fa-database dx-icono-titulo" aria-hidden="true"></i>Registros del sistema</h3>
                <table class="dx-registros">
                    <tbody>
                        @foreach ($totales as $etiqueta => $total)
                            <tr>
                                <th scope="row" style="font-weight:400; text-align:left;">{{ $etiqueta }}</th>
                                <td class="derecha"><strong>{{ number_format($total) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </article>
        </div>
    </section>

    {{-- Detalle de pacientes frecuentes --}}
    <section class="card dx-bloque" aria-labelledby="t-top">
        <div class="card-cabecera">
            <h2 id="t-top"><i class="fas fa-ranking-star dx-icono-titulo" aria-hidden="true"></i>Detalle de los pacientes más frecuentes</h2>
        </div>
        <div class="tabla">
            <table class="podio">
                <caption class="sr-only">Pacientes con más visitas en los últimos 12 meses</caption>
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Paciente</th>
                        <th scope="col">Edad</th>
                        <th scope="col">Visitas (12 meses)</th>
                        <th scope="col">Especialidad que más visita</th>
                        <th scope="col">Última visita</th>
                        <th scope="col"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($topPacientes as $i => $p)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $p->NOM_PAC }} {{ $p->APE_PAC }}<br><small>{{ $p->COD_PAC }} · CI {{ $p->CI_PAC }}</small></td>
                            <td>{{ $p->EDAD }}</td>
                            <td><strong>{{ $p->VISITAS }}</strong></td>
                            <td>{{ $p->FAVORITA }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->ULTIMA)->format('d/m/Y') }}</td>
                            <td>
                                <a class="btn sm" href="{{ route('reportes.paciente', $p->COD_PAC) }}">
                                    <i class="fas fa-file-medical" aria-hidden="true"></i> Reporte
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="vacio">Todavía no hay atenciones registradas. Aparecerán aquí cuando se atienda la primera cita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Últimos usuarios --}}
    <section class="card" aria-labelledby="t-usuarios">
        <h2 id="t-usuarios"><i class="fas fa-user-plus dx-icono-titulo" aria-hidden="true"></i>Últimos usuarios registrados</h2>
        <div class="tabla" style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Usuario</th>
                        <th scope="col">Rol</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Último acceso</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ultimos as $u)
                        <tr>
                            <td>{{ $u->USR_USR }}</td>
                            <td>{{ $u->DES_ROL }}</td>
                            <td><span class="badge {{ strtolower($u->EST_USR) }}">{{ $u->EST_USR }}</span></td>
                            <td>{{ $u->FECULT_USR ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    CIES.linea('g-serie', @json($serie30['etiquetas']), { 'Atendidos': @json($serie30['atendidas']), 'Citas agendadas': @json($serie30['agendadas']) });

    CIES.barras('g-top',
        {!! json_encode($topPacientes->map(fn ($p) => $p->NOM_PAC . ' ' . explode(' ', $p->APE_PAC)[0])->values(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!},
        { 'Visitas': @json($topPacientes->pluck('VISITAS')->values()) },
        { horizontal: true, colores: '#cc783c', sufijo: ' visitas' });

    CIES.barras('g-esp',
        @json($porEspecialidad->pluck('DES_ESP')->values()),
        { 'Atenciones': @json($porEspecialidad->pluck('ATENDIDAS')->values()) },
        { horizontal: true, multicolor: true });

    CIES.barras('g-espmes', @json($espPorMes['etiquetas']), @json($espPorMes['series']), { apilado: true });

    CIES.barras('g-medico',
        {!! json_encode($porMedico->map(fn ($m) => $m->TIT_EMP . ' ' . explode(' ', $m->APE_EMP)[0] . ' · ' . \Illuminate\Support\Str::limit($m->DES_ESP, 14, '.'))->values(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!},
        { 'Pacientes distintos': @json($porMedico->pluck('PACIENTES')->values()), 'Atenciones': @json($porMedico->pluck('ATENDIDAS')->values()) },
        { horizontal: true });

    CIES.dona('g-estados', @json(array_keys($kpi['porEstado'])), @json(array_values($kpi['porEstado'])),
        { colores: ['#3b82f6', '#4c7d5f', '#eab308', '#ec4899', '#ef4444', '#94a3b8'] });

    CIES.barras('g-ingresos', @json($ingresos['etiquetas']), { 'Ingresos': @json($ingresos['valores']) }, { moneda: true });

    CIES.dona('g-sexo', @json(array_keys($perfil['sexo'])), @json(array_values($perfil['sexo'])), { colores: ['#cc783c', '#4c7d5f'] });
    CIES.barras('g-edad', @json(array_keys($perfil['edades'])), { 'Pacientes': @json(array_values($perfil['edades'])) }, { colores: '#4c7d5f' });

    CIES.dona('g-camas', @json(array_keys($camas['estados'])), @json(array_values($camas['estados'])),
        { colores: ['#4c7d5f', '#e11d48', '#eab308'] });
</script>
@endpush