@extends('layouts.admin')

@section('titulo', 'Notificaciones')

@push('head')
<style>
    /* ===== Notificaciones: presentación (solo estilos) ===== */
    .noti-card { padding: 0; overflow: hidden; border-radius: 18px; }
        background: linear-gradient(180deg, #eef6f1 0%, #fff 100%); }
    .noti-card .noti-cuerpo { padding: 16px 22px 20px; overflow-x: auto; }
    .noti-card table { border: 1px solid var(--borde); border-radius: 14px; border-collapse: separate; border-spacing: 0; overflow: hidden; }
    .noti-card th { background: linear-gradient(180deg, #e9f3ec, #e2eee6); color: var(--cies-dark); }
    .noti-card tbody tr:nth-child(even) td { background: #fafcfb; }
    .noti-card tbody tr:hover td { background: #f1f8f3; }
    .noti-card td { vertical-align: middle; }
    .noti-card tr.noti-nueva td:first-child { box-shadow: inset 3px 0 0 var(--naranja); }
    .noti-card tr.noti-nueva td { background: #fffaf5; }
    .noti-fecha { display: flex; flex-direction: column; line-height: 1.3; white-space: nowrap; }
    .noti-fecha .f-dia { font-weight: 700; color: var(--titulo); }
    .noti-fecha .f-hora { font-size: 12.5px; color: var(--suave); }
    .noti-card .badge { display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
    .noti-card .badge.baja { background: #e3f1e8; color: #25603d; border: 1px solid #c3dfcc; }
    .noti-card .badge.critica { background: #fde8e8; color: #b42323; border: 1px solid #f4c2c2; }
    .noti-card .badge::before { font-family: 'Font Awesome 6 Free'; font-weight: 900; font-size: 10px; content: "\f05a"; }
    .noti-card .badge.critica::before { content: "\f071"; }
    .noti-msg { color: var(--texto); line-height: 1.5; min-width: 260px; }
    .noti-ref { display: inline-block; font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', monospace; font-size: 12.5px; font-weight: 600; color: var(--cies-prof);
        background: #eef5f0; border: 1px solid #d6e7dc; padding: 2px 8px; border-radius: 6px; white-space: nowrap; }
    .noti-estado { display: inline-flex; align-items: center; gap: 7px; font-size: 13px; font-weight: 600; color: var(--suave); white-space: nowrap; }
    .noti-estado::before { content: ""; width: 8px; height: 8px; border-radius: 50%; background: #b9c4be; }
    .noti-estado.nueva { color: #9a4d1c; }
    .noti-estado.nueva::before { background: var(--naranja); box-shadow: 0 0 0 3px rgba(204,120,60,.18); }
    .noti-vacio { padding: 40px 10px 34px; display: flex; flex-direction: column; align-items: center; gap: 6px; text-align: center; color: var(--suave); font-size: 14.5px; }
    .noti-vacio i { width: 62px; height: 62px; border-radius: 50%; display: grid; place-items: center; font-size: 24px; background: var(--cies-bg); color: var(--cies); margin-bottom: 8px; box-shadow: 0 0 0 8px #f5faf7; }
</style>
@endpush

@section('contenido')
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-bell"></i></div>
        <div class="enc-txt">
            <h1>Notificaciones</h1>
            <p class="sub">Avisos del sistema. Las alertas críticas (RN46) llegan al administrador y al auditor.</p>
        </div>
    </div>

    <div class="card noti-card">
        <div class="noti-cuerpo">
        <table>
            <thead><tr><th>Fecha</th><th>Tipo</th><th>Mensaje</th><th>Referencia</th><th>Estado</th></tr></thead>
            <tbody>
                @forelse ($notificaciones as $n)
                    <tr @class(['noti-nueva' => $n->EST_NOT === 'Enviada'])>
                        <td style="white-space: nowrap;"><span class="noti-fecha"><span class="f-dia">{{ \Carbon\Carbon::parse($n->FEC_NOT)->format('d/m/Y') }}</span> <span class="f-hora">{{ \Carbon\Carbon::parse($n->FEC_NOT)->format('H:i') }}</span></span></td>
                        <td>
                            <span class="badge {{ $n->TIP_NOT === 'Alerta crítica' ? 'critica' : 'baja' }}">{{ $n->TIP_NOT }}</span>
                        </td>
                        <td class="noti-msg">{{ $n->MSG_NOT }}</td>
                        <td>@if ($n->REF_NOT)<span class="noti-ref">{{ $n->REF_NOT }}</span>@endif</td>
                        <td><span @class(['noti-estado', 'nueva' => $n->EST_NOT === 'Enviada'])>{{ $n->EST_NOT === 'Enviada' ? 'Nueva' : $n->EST_NOT }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="noti-vacio"><i class="fas fa-bell-slash"></i>No tienes notificaciones.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
@endsection

