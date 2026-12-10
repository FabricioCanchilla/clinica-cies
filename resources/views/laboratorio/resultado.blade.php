@extends('layouts.admin')

@section('titulo', 'Cargar resultado')

@push('head')
<style>
    /* ===== Laboratorio · Cargar resultado: presentación ===== */
    .lb-form { max-width: 820px; background: #fff; border: 1px solid var(--borde); border-top: 4px solid var(--cies); border-radius: 16px; padding: 24px 26px; box-shadow: var(--sombra); }
    .lb-form textarea { background: #fff !important; border: 1.5px solid var(--borde-input) !important; border-radius: 10px !important; }
    .lb-form textarea:focus { outline: none; border-color: var(--cies) !important; box-shadow: 0 0 0 3px var(--foco); }
    .lb-form input[type=file] { padding: 14px; border: 1.5px dashed var(--cies-borde); border-radius: 12px; background: #f7faf8; }
    .lb-form .lb-critico { padding: 12px 14px; border: 1px solid #ecd3c0; border-left: 4px solid #CC783C; border-radius: 10px; background: #fdf7f2; color: #6b3d1c; font-weight: 600; }
    .lb-form .lb-critico input { accent-color: #CC783C; width: 17px !important; height: 17px; }
    .lb-form .form-pie { margin-top: 4px; }
    .lb-indicacion { display: flex; gap: 10px; align-items: flex-start; background: #f6f9f7; border: 1px solid var(--cies-borde); border-radius: 12px; padding: 12px 16px; margin: 0 0 18px !important; max-width: 820px; }
    .lb-indicacion::before { content: "\f0f0"; font-family: 'Font Awesome 6 Free'; font-weight: 900; color: var(--cies-dark); margin-top: 1px; }
    .encabezado-pagina .sub .badge.critica { display: none; }
</style>
@endpush

@section('contenido')
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-file-arrow-up"></i></div>
        <div class="enc-txt">
    <h1>Cargar resultado</h1>
    <p class="sub">
        Orden {{ $orden->COD_ORD }} · {{ $orden->NOM_SRV }} · {{ $orden->NOM_PAC }} {{ $orden->APE_PAC }} (CI {{ $orden->CI_PAC }})
        @if ($orden->PRI_ORD === 'Urgente')
            <span class="badge critica">Urgente</span>
        @endif
    </p>
        </div>
    </div>

    @if ($orden->IND_ORD)
        <p class="sub lb-indicacion">Indicación del médico: {{ $orden->IND_ORD }}</p>
    @endif

    <form method="POST" action="{{ route('laboratorio.resultado.guardar', $orden->COD_ORD) }}" class="formulario ancho lb-form" enctype="multipart/form-data">
        @csrf

        <label for="descripcion">Resultado (máx. 500 caracteres)</label>
        <textarea id="descripcion" name="descripcion" rows="6" maxlength="500" required
                  style="width: 100%; padding: 10px 12px; margin-bottom: 16px; background: var(--bg); border: 1px solid var(--borde-input); border-radius: 8px; font-family: inherit; font-size: 14px;">{{ old('descripcion') }}</textarea>

        <label for="archivo">Informe adjunto (opcional · PDF, JPG o PNG, máx. 5 MB)</label>
        <input type="file" id="archivo" name="archivo" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/*"
               style="width: 100%; margin-bottom: 16px;">

        <label class="lb-critico" style="display: flex; align-items: center; gap: 8px; font-size: 14px; margin-bottom: 20px;">
            <input type="checkbox" name="critico" value="1" style="width: auto; margin: 0;" @checked(old('critico'))>
            Hay un valor crítico (al publicar se avisa al médico)
        </label>

        <div class="form-pie">
        <button type="submit" class="btn principal"><i class="fas fa-floppy-disk"></i> Guardar resultado</button>
        <a href="{{ route('laboratorio.dashboard') }}" class="btn"><i class="fas fa-arrow-left"></i> Volver</a>
        </div>
    </form>
@endsection