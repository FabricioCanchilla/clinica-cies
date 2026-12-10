@extends('layouts.admin')

@section('titulo', 'Ficha del paciente')

@push('head')
<style>
    /* ===== Ficha del paciente (recepción): presentación ===== */
    .fp-ficha { display: flex; gap: 22px; align-items: center; background: linear-gradient(115deg, #eef5f0 0%, #fff 62%); border: 1px solid var(--cies-borde); border-radius: 18px;
        padding: 24px 28px; margin-bottom: 24px; position: relative; overflow: hidden; box-shadow: var(--sombra); }
    .fp-ficha::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background: var(--naranja); }
    .fp-av { width: 72px; height: 72px; flex-shrink: 0; border-radius: 50%; background: var(--cies-dark); color: #fff; display: grid; place-items: center; font-size: 24px; font-weight: 800;
        letter-spacing: .02em; box-shadow: 0 0 0 5px #fff, 0 0 0 6px var(--cies-borde); }
    .fp-ficha h1 { font-size: 28px; color: var(--cies-prof); margin: 0 0 8px; }
    .fp-ficha .sub { margin: 0; display: flex; flex-wrap: wrap; gap: 8px 10px; align-items: center; font-size: 0; }
    .fp-chip { display: inline-flex; align-items: center; gap: 7px; font-size: 13px; font-weight: 600; padding: 5px 11px; border-radius: 999px; background: #fff; border: 1px solid var(--borde); color: #3e4a44; }
    .fp-chip.codigo { background: var(--cies-dark); border-color: var(--cies-dark); color: #fff; font-family: 'SFMono-Regular', Consolas, monospace; font-size: 12.5px; }
    .fp-chip i { color: var(--naranja); font-size: 12px; }
    .fp-tabla td { vertical-align: middle; }
    .fp-ase { display: inline-flex; align-items: center; gap: 10px; font-weight: 700; color: var(--titulo); }
    .fp-ase::before { content: "\f3ed"; font-family: 'Font Awesome 6 Free'; font-weight: 900; width: 32px; height: 32px; border-radius: 9px; display: grid; place-items: center; font-size: 13px;
        background: var(--cies-bg); color: var(--cies-dark); }
    .fp-estado { display: inline-flex; align-items: center; gap: 6px; padding: 4px 11px; border-radius: 999px; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: .03em; }
    .fp-estado::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    .fp-estado.ok { background: #e3f1e8; color: #25603d; border: 1px solid #c3dfcc; }
    .fp-estado.mal { background: #fde8e8; color: #b42323; border: 1px solid #f4c2c2; }
    .fp-nueva { margin-top: 16px; padding: 16px 18px 4px; border-radius: 14px; background: #f7faf8; border: 1px dashed var(--cies-borde); }
    .fp-nueva-tit { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 800; color: var(--cies-dark); text-transform: uppercase; letter-spacing: .05em; margin-bottom: 12px; }
    .fp-nueva form label { font-size: 12.5px; font-weight: 700; color: #3e4a44; }
    .fp-cancelar input { padding: 7px 10px !important; border: 1.5px solid var(--borde-input) !important; border-radius: 9px !important; font-size: 13px !important; background: #fff; }
    .fp-cancelar input:focus { outline: none; border-color: #e3a59b !important; box-shadow: 0 0 0 3px rgba(192,80,77,.12); }
    .fp-acciones { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
    @media (max-width: 900px) { .fp-ficha { flex-direction: column; align-items: flex-start; } }
</style>
@endpush

@section('contenido')
    @php
        // Solo presentación: iniciales y tono para los avatares
        $tonos = [['#2F5A40','#E3EFE7'],['#8A4A1D','#FBEFE5'],['#1E6E64','#E1F3F0'],['#7A5A12','#FBF3E0'],['#4B6A2C','#EEF4E6'],['#7F3F1A','#F6E6DC']];
        $estilo = fn ($texto) => '--c:' . $tonos[crc32((string) $texto) % count($tonos)][0] . ';--cb:' . $tonos[crc32((string) $texto) % count($tonos)][1];
        $iniciales = fn ($texto) => mb_strtoupper(collect(preg_split('/[\s._-]+/', trim((string) $texto)))->filter()->take(2)->map(fn ($x) => mb_substr($x, 0, 1))->implode(''));
    @endphp
    <div class="fp-ficha">
        <div class="fp-av">{{ $iniciales($p->NOM_PAC . ' ' . $p->APE_PAC) }}</div>
        <div>
    <h1>{{ $p->NOM_PAC }} {{ $p->APE_PAC }}</h1>
    <p class="sub">
        <span class="fp-chip codigo">{{ $p->COD_PAC }}</span><span class="fp-chip">CI {{ $p->CI_PAC }}</span><span class="fp-chip">{{ \Carbon\Carbon::parse($p->FECNAC_PAC)->age }} años</span>
        <span class="fp-chip"><i class="fas fa-phone"></i>Tel. {{ $p->TEL_PAC }}</span><span class="fp-chip"><i class="fas fa-envelope"></i>{{ $p->COR_PAC }}</span><span class="fp-chip"><i class="fas fa-location-dot"></i>{{ $p->DIR_PAC }}</span>
    </p>
        </div>
    </div>

    <div class="card tarjeta-seccion" style="overflow-x: auto; margin-bottom: 24px;">
        <div class="ts-cab"><h2><i class="fas fa-shield-heart"></i> Seguros (RF038)</h2></div>
        <div class="ts-cuerpo">
        @if ($seguros->isEmpty())
            <div class="ts-vacio"><i class="fas fa-shield-halved"></i>El paciente no tiene seguros registrados.</div>
        @else
            <table class="fp-tabla">
                <thead><tr><th>Aseguradora</th><th>Afiliación</th><th>Validado</th><th>Vence</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                    @foreach ($seguros as $s)
                        <tr>
                            <td><span class="fp-ase">{{ $s->DES_ASE }}</span></td>
                            <td><span class="codigo">{{ $s->NROAFIL_SEG }}</span></td>
                            <td class="nowrap">{{ \Carbon\Carbon::parse($s->FECVAL_SEG)->format('d/m/Y') }}</td>
                            <td class="nowrap"><b>{{ \Carbon\Carbon::parse($s->FECVEN_SEG)->format('d/m/Y') }}</b></td>
                            <td><span class="fp-estado {{ $s->EST_SEG === 'Vigente' ? 'ok' : 'mal' }}">{{ $s->EST_SEG }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('recepcion.seguros.revalidar', $s->COD_SEG) }}">
                                    @csrf
                                    <button type="submit" class="btn sm"><i class="fas fa-rotate"></i> Verificar vigencia</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

    <div class="formulario ancho fp-nueva" style="max-width: none;">
        <div class="fp-nueva-tit"><i class="fas fa-file-shield"></i> Validar una póliza nueva</div>
        <form method="POST" action="{{ route('recepcion.seguros.guardar', $p->COD_PAC) }}"
              style="display:grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 0 12px; align-items: end;">
            @csrf
            <div><label>Aseguradora</label>
                <select name="aseguradora" required>
                    @foreach ($aseguradoras as $a)
                        <option value="{{ $a->COD_ASE }}" @selected(old('aseguradora') === $a->COD_ASE)>{{ $a->DES_ASE }}</option>
                    @endforeach
                </select>
            </div>
            <div><label>N.º de afiliación</label><input name="afiliacion" maxlength="15" required value="{{ old('afiliacion') }}"></div>
            <div><label>Vence el</label><input type="date" name="vencimiento" required value="{{ old('vencimiento') }}"></div>
            <div><button type="submit" class="btn principal" style="margin-bottom: 14px;"><i class="fas fa-shield-halved"></i> Validar póliza</button></div>
        </form>
    </div>
        </div>
    </div>

    <div class="card tarjeta-seccion" style="overflow-x: auto;">
        <div class="ts-cab"><h2><i class="fas fa-calendar-check"></i> Citas (coordinación de agenda)</h2></div>
        <div class="ts-cuerpo">
        @if ($citas->isEmpty())
            <div class="ts-vacio"><i class="fas fa-calendar"></i>Sin citas.</div>
        @else
            <table class="fp-tabla">
                <thead><tr><th>Cita</th><th>Fecha</th><th>Médico</th><th>Servicio</th><th>Estado</th><th>Acciones de la clínica</th></tr></thead>
                <tbody>
                    @foreach ($citas as $c)
                        <tr>
                            <td><span class="codigo">{{ $c->COD_CIT }}</span></td>
                            <td><span class="fecha-hora"><span class="f-dia">{{ \Carbon\Carbon::parse($c->FEC_CIT)->format('d/m/Y') }}</span> <span class="f-hora">{{ substr($c->HOR_CIT, 0, 5) }}</span></span></td>
                            <td><div class="persona" data-ini="{{ $iniciales($c->NOM_EMP . ' ' . $c->APE_EMP) }}" style="{{ $estilo($c->NOM_EMP . $c->APE_EMP) }}"><strong>{{ $c->TIT_EMP }} {{ $c->NOM_EMP }} {{ $c->APE_EMP }}</strong></div></td>
                            <td>{{ $c->NOM_SRV }}</td>
                            <td><span class="badge estado-{{ \Illuminate\Support\Str::slug((string) $c->EST_CIT) }}">{{ $c->EST_CIT }}</span></td>
                            <td><div class="fp-acciones">
                                @if (in_array($c->EST_CIT, ['Confirmada', 'Atendida', 'Pendiente de pago'], true))
                                    <a href="{{ route('ordenes.pago', $c->COD_CIT) }}" class="btn sm"><i class="fas fa-file-invoice-dollar"></i> Orden de pago</a>
                                @endif
                                @if ($c->EST_CIT === 'Confirmada')
                                    <a href="{{ route('recepcion.reprogramar', $c->COD_CIT) }}" class="btn sm"><i class="fas fa-calendar-alt"></i> Reprogramar</a>
                                @endif
                                @if (in_array($c->EST_CIT, ['Confirmada', 'Pendiente de pago'], true))
                                    <form method="POST" action="{{ route('recepcion.cancelar', $c->COD_CIT) }}" class="fp-cancelar" style="display:inline-flex; gap:6px;">
                                        @csrf
                                        <input name="motivo" required minlength="10" maxlength="150" placeholder="Motivo de la cancelación"
                                               style="padding:7px 10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px; width: 200px;">
                                        <button type="submit" class="btn sm peligro" onclick="return confirm('Se cancela por la clínica y se devuelve el 100 % del anticipo (RN21). ¿Continuar?');"><i class="fas fa-xmark"></i> Cancelar</button>
                                    </form>
                                @endif
                            </div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        </div>
    </div>
@endsection
