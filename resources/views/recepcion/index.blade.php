@extends('layouts.admin')

@section('titulo', 'Recepción')

@push('head')
<style>
    /* ===== Recepción: presentación (solo estilos) ===== */
    .rc-resumen { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 26px; }
    @media (max-width: 1200px) { .rc-resumen { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .rc-resumen .estado-tarjeta .num { font-size: 28px; font-variant-numeric: tabular-nums; }
    .rc-hora { display: inline-flex; align-items: center; gap: 7px; font-weight: 800; color: var(--cies-prof); font-variant-numeric: tabular-nums; white-space: nowrap; }
    .rc-hora::before { content: "\f017"; font-family: 'Font Awesome 6 Free'; font-weight: 400; font-size: 12px; color: var(--tenue); }
    .rc-tabla td { vertical-align: middle; }
    .rc-tabla .persona a { color: var(--titulo); font-weight: 600; text-decoration: none; }
    .rc-tabla .persona a:hover { color: var(--cies-dark); text-decoration: underline; }
    .rc-llegada { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; font-size: 12.5px; font-weight: 700; white-space: nowrap; }
    .rc-llegada.ok { background: #e3f1e8; color: #25603d; border: 1px solid #c3dfcc; }
    .rc-llegada.tarde { background: #fdeceb; color: #a3302b; border: 1px solid #f4c2c2; }
    .rc-acciones { white-space: nowrap; }
    .rc-acciones form { display: inline; }
    .rc-acciones .btn { margin-left: 4px; }
    .rc-libres { display: inline-flex; align-items: center; gap: 10px; min-width: 150px; }
    .rc-libres b { min-width: 22px; font-variant-numeric: tabular-nums; color: var(--titulo); }
    .rc-libres .rc-bar { flex: 1; max-width: 110px; height: 7px; border-radius: 99px; background: #eef2ef; overflow: hidden; }
    .rc-libres .rc-bar span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #86a873, var(--cies-dark)); }
    .rc-sinhorario { font-size: 12.5px; color: var(--suave); font-style: italic; }
    .rc-proxima { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 8px; background: #eef5f0; border: 1px solid #d6e7dc; color: var(--cies-prof); font-weight: 700; font-variant-numeric: tabular-nums; }
    .rc-espacios { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; margin-bottom: 14px; }
    @media (max-width: 1300px) { .rc-espacios { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    .rc-cons { --c: #4c7d5f; --cb: #e6f1ea; position: relative; display: flex; gap: 12px; align-items: flex-start; background: #fff; border: 1px solid var(--borde); border-radius: 14px; padding: 14px 14px 14px 16px;
        box-shadow: var(--sombra); overflow: hidden; }
    .rc-cons::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: var(--c); }
    .rc-cons.ocupado { --c: #c0504d; --cb: #fdeceb; }
    .rc-cons .ico { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; display: grid; place-items: center; font-size: 15px; background: var(--cb); color: var(--c); }
    .rc-cons .est { font-size: 15px; font-weight: 800; color: var(--c); }
    .rc-cons .lbl { font-size: 12.5px; color: var(--suave); line-height: 1.4; margin-top: 2px; }
    .rc-camas { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 28px; }
    .rc-camas .estado-tarjeta .num { font-size: 26px; }
</style>
@endpush

@section('contenido')
    @php
        // Solo presentación: avatar con iniciales y tono
        $tonos = [['#2F5A40','#E3EFE7'],['#8A4A1D','#FBEFE5'],['#1E6E64','#E1F3F0'],['#7A5A12','#FBF3E0'],['#4B6A2C','#EEF4E6'],['#7F3F1A','#F6E6DC']];
        $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
        $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
        $maxLibres = max(1, (int) collect($medicos)->where('TIENE_HORARIO', true)->max('LIBRES'));
    @endphp
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-clipboard-check"></i></div>
        <div class="enc-txt">
            <h1>Recepción · {{ \Carbon\Carbon::today()->format('d/m/Y') }}</h1>
            <p class="sub">Check-in de llegada y disponibilidad en tiempo real (RF037). Tolerancia de llegada: 15 minutos (RN23).</p>
        </div>
    </div>

    <div class="rc-resumen" data-vivo>
        <div class="estado-tarjeta" style="--c: #4C7D5F; --cb: #e6f1ea;"><div class="ico"><i class="fas fa-calendar-day"></i></div><div><div class="num">{{ $citas->whereIn('EST_CIT', ['Confirmada', 'En espera', 'En consulta'])->count() }}</div><div class="lbl">Citas por atender hoy</div></div></div>
        <div class="estado-tarjeta" style="--c: #CC783C; --cb: #fbeee3;"><div class="ico"><i class="fas fa-person-walking-arrow-right"></i></div><div><div class="num">{{ $citas->filter(fn ($c) => $c->CHECKIN)->count() }}</div><div class="lbl">Pacientes que llegaron</div></div></div>
        <div class="estado-tarjeta" style="--c: #3F8A7A; --cb: #e1efeb;"><div class="ico"><i class="fas fa-door-open"></i></div><div><div class="num">{{ $consultorios->where('OCUPADO', false)->count() }} / {{ $consultorios->count() }}</div><div class="lbl">Consultorios libres ahora</div></div></div>
        <div class="estado-tarjeta" style="--c: #B9975B; --cb: #f7f1e4;"><div class="ico"><i class="fas fa-bed"></i></div><div><div class="num">{{ $camas['Disponible'] ?? 0 }}</div><div class="lbl">Camas disponibles ({{ $camas->sum() }} en total)</div></div></div>
    </div>

    <div class="card tarjeta-seccion" style="overflow-x: auto; margin-bottom: 28px;" data-vivo>
        <div class="ts-cab"><h2><i class="fas fa-calendar-check"></i> Citas de hoy</h2></div>
        <div class="ts-cuerpo">
        @if ($citas->isEmpty())
            <div class="ts-vacio"><i class="fas fa-calendar"></i>No hay citas para hoy.</div>
        @else
            <table class="rc-tabla">
                <thead><tr><th>Hora</th><th>Paciente</th><th>Médico</th><th>Servicio</th><th>Estado</th><th>Llegada</th><th></th></tr></thead>
                <tbody>
                    @foreach ($citas as $c)
                        <tr>
                            <td><strong class="rc-hora">{{ substr($c->HOR_CIT, 0, 5) }}</strong></td>
                            <td><div class="persona" data-ini="{{ $iniciales($c->NOM_PAC . ' ' . $c->APE_PAC) }}" style="{{ $estilo($c->NOM_PAC . $c->APE_PAC) }}"><div class="datos"><a href="{{ route('recepcion.paciente', $c->COD_PAC) }}">{{ $c->NOM_PAC }} {{ $c->APE_PAC }}</a><br><small>CI {{ $c->CI_PAC }}</small></div></div></td>
                            <td>{{ $c->TIT_EMP }} {{ $c->NOM_EMP }} {{ $c->APE_EMP }}</td>
                            <td>{{ $c->NOM_SRV }}<br><small>{{ $c->NOM_CON }}</small></td>
                            <td><span class="badge estado-{{ \Illuminate\Support\Str::slug($c->EST_CIT) }}">{{ $c->EST_CIT }}</span></td>
                            <td>
                                @if ($c->CHECKIN)
                                    <span class="rc-llegada ok"><i class="fas fa-check"></i> {{ \Carbon\Carbon::parse($c->CHECKIN)->format('H:i') }}</span>
                                @elseif ($c->EST_CIT === 'Confirmada' && $c->FUERA_TOLERANCIA)
                                    <span class="rc-llegada tarde"><i class="fas fa-clock"></i> Fuera de tolerancia</span>
                                @else
                                    <small>—</small>
                                @endif
                            </td>
                            <td style="white-space: nowrap;" class="rc-acciones">
                                <a href="{{ route('ordenes.pago', $c->COD_CIT) }}" class="btn sm" title="Orden de pago"><i class="fas fa-file-invoice-dollar"></i> OP</a>
                                @if ($c->EST_CIT === 'Confirmada' && !$c->CHECKIN)
                                    @if (!$c->FUERA_TOLERANCIA)
                                        <form method="POST" action="{{ route('recepcion.checkin', $c->COD_CIT) }}" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn principal"><i class="fas fa-sign-in-alt"></i> Check-in</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('recepcion.inasistencia', $c->COD_CIT) }}" style="display:inline;"
                                              onsubmit="return confirm('La cita pasará a No asistio y el anticipo se pierde (RN23). ¿Continuar?');">
                                            @csrf
                                            <button type="submit" class="btn peligro"><i class="fas fa-user-xmark"></i> Marcar inasistencia</button>
                                        </form>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        </div>
    </div>

    <div class="card tarjeta-seccion naranja" style="overflow-x: auto; margin-bottom: 28px;">
        <div class="ts-cab"><h2><i class="fas fa-user-doctor"></i> Disponibilidad de médicos hoy</h2></div>
        <div class="ts-cuerpo">
        <table class="rc-tabla">
            <thead><tr><th>Médico</th><th>Especialidad</th><th>Horas libres hoy</th><th>Próxima hora libre</th></tr></thead>
            <tbody>
                @forelse ($medicos as $m)
                    <tr>
                        <td><div class="persona" data-ini="{{ $iniciales($m->NOM_EMP . ' ' . $m->APE_EMP) }}" style="{{ $estilo($m->NOM_EMP . $m->APE_EMP) }}"><strong>{{ $m->TIT_EMP }} {{ $m->NOM_EMP }} {{ $m->APE_EMP }}</strong></div></td>
                        <td>{{ $m->DES_ESP }}</td>
                        <td>@if ($m->TIENE_HORARIO)<span class="rc-libres"><b>{{ $m->LIBRES }}</b><span class="rc-bar"><span style="width: {{ round(100 * (int) $m->LIBRES / $maxLibres) }}%"></span></span></span>@else<span class="rc-sinhorario">Sin horario registrado</span>@endif</td>
                        <td>@if ($m->PROXIMA)<span class="rc-proxima">{{ $m->PROXIMA }}</span>@else — @endif</td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="ts-vacio"><i class="fas fa-user-doctor"></i>No hay médicos registrados.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

    <h2 class="seccion"><i class="fas fa-door-open"></i> Consultorios y camas</h2>
    <div class="rc-espacios">
        @foreach ($consultorios as $k)
            <div @class(['rc-cons', 'ocupado' => $k->OCUPADO])>
                <div class="ico"><i class="fas {{ $k->OCUPADO ? 'fa-user-doctor' : 'fa-door-open' }}"></i></div>
                <div>
                <div class="est">{{ $k->OCUPADO ? 'Ocupado' : 'Libre' }}</div>
                <div class="lbl">{{ $k->NOM_CON }} · {{ $k->UBI_CON }}</div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="rc-camas">
        @foreach (['Disponible' => ['#4C7D5F', '#e6f1ea', 'fa-bed'], 'Ocupada' => ['#C0504D', '#fdeceb', 'fa-bed-pulse'], 'Limpieza' => ['#CC783C', '#fbeee3', 'fa-broom']] as $est => $color)
            <div class="estado-tarjeta" style="--c: {{ $color[0] }}; --cb: {{ $color[1] }};">
                <div class="ico"><i class="fas {{ $color[2] }}"></i></div>
                <div>
                <div class="num" style="color: {{ $color[0] }};">{{ $camas[$est] ?? 0 }}</div>
                <div class="lbl">Camas en estado «{{ $est }}»</div>
                </div>
            </div>
        @endforeach
    </div>

    @php
        $panel = app(\App\Services\IndicadoresRolService::class)->recepcion();
        // Solo presentación: colores de los gráficos con la paleta de la clínica (los datos no cambian).
        $coloresEstado = ['Atendida' => '#3F8A7A', 'Confirmada' => '#4C7D5F', 'En espera' => '#D9895B', 'En consulta' => '#86A873',
            'Pendiente de pago' => '#E0A93B', 'No asistió' => '#A65A2C', 'No asistio' => '#A65A2C', 'Cancelada' => '#C0504D', 'Expirada' => '#9AA5A0'];
        foreach ($panel['graficos'] as $i => $gr) {
            if ($gr['id'] === 'rc-horas' && !empty($gr['series'])) {
                $panel['graficos'][$i]['op']['colores'] = array_map(fn ($e) => $coloresEstado[$e] ?? '#9AA5A0', array_keys($gr['series']));
            } elseif ($gr['id'] === 'rc-estados' && !empty($gr['etiquetas'])) {
                $panel['graficos'][$i]['op']['colores'] = array_map(fn ($e) => $coloresEstado[$e] ?? '#9AA5A0', $gr['etiquetas']);
            } elseif ($gr['id'] === 'rc-esp' && !empty($gr['series']['Citas'])) {
                $maxE = max($gr['series']['Citas']);
                $panel['graficos'][$i]['op']['colores'] = array_map(function ($v) use ($maxE) {
                    $t = $maxE > 0 ? $v / $maxE : 0; $a = [168, 197, 178]; $b = [47, 90, 64];
                    return sprintf('#%02x%02x%02x', ...array_map(fn ($x, $y) => (int) round($x + ($y - $x) * $t), $a, $b));
                }, $gr['series']['Citas']);
            }
        }
    @endphp
    <h2 class="seccion"><i class="fas fa-chart-column"></i> Panorama del día</h2>
    @include('partials.panel-graficos', ['panel' => $panel])
@endsection
