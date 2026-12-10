@extends('layouts.admin')

@section('titulo', 'Registrar paciente')

@push('head')
<style>
    /* ===== Registrar paciente: presentación (solo estilos) ===== */
    .rp-form { max-width: 940px; }
    .rp-form .grilla { display: grid; grid-template-columns: 1fr 1fr; gap: 0 16px; }
    .rp-form .grilla .ancho-completo { grid-column: 1 / -1; }
    .rp-form .seccion-tit .n i { font-size: 12px; }
    .rp-consent { display: flex; gap: 12px; align-items: flex-start; margin: 4px 0 18px; padding: 14px 16px; border-radius: 12px; background: #f4f9f6; border: 1px solid var(--cies-borde); border-left: 4px solid var(--cies); }
    .rp-consent .ico { width: 34px; height: 34px; flex-shrink: 0; border-radius: 10px; display: grid; place-items: center; background: var(--cies); color: #fff; font-size: 14px; }
    .rp-consent label { display: flex !important; gap: 10px; align-items: flex-start; font-weight: 600 !important; color: var(--titulo) !important; margin: 0 !important; cursor: pointer; line-height: 1.5; }
    .rp-consent input[type=checkbox] { width: 18px !important; height: 18px; margin-top: 2px !important; accent-color: var(--cies-dark); flex-shrink: 0; }
    .rp-consent label { flex-wrap: wrap; }
    .rp-consent .msg-error { order: 3; flex-basis: 100%; margin: 2px 0 0 28px !important; }
    .rp-nota { display: flex; gap: 8px; align-items: center; font-size: 12.5px; color: var(--suave); margin-left: auto; }
    @media (max-width: 800px) { .rp-form .grilla { grid-template-columns: 1fr; } .rp-nota { margin-left: 0; } }
</style>
@endpush

@section('contenido')
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-user-plus"></i></div>
        <div class="enc-txt">
            <h1>Registrar paciente</h1>
            <p class="sub">Se crea la ficha y su cuenta con rol Paciente. El usuario es el CI y la clave temporal se cambia en el primer ingreso.</p>
        </div>
    </div>

    <div class="card formulario ancho con-secciones rp-form">
        <form method="POST" action="{{ route('recepcion.pacientes.guardar') }}" data-avisos>
            @csrf
            <div class="aviso-faltan" role="alert"><i class="fas fa-circle-exclamation"></i><span>Faltan <b class="n-faltan">0</b> datos por completar. Revisa los campos marcados en rojo.</span></div>

            <div class="seccion-form">
            <div class="seccion-tit"><span class="n">1</span><span><b>Datos personales</b><small>Identificación del paciente</small></span></div>
            <div class="grilla">
                <div><label>CI</label><input name="ci" value="{{ old('ci', $ci) }}" required maxlength="10" inputmode="numeric"></div>
                <div><label>Fecha de nacimiento</label><input type="date" name="fecnac" value="{{ old('fecnac') }}" required max="{{ now()->subDay()->toDateString() }}"></div>
                <div><label>Nombres</label><input name="nombres" value="{{ old('nombres') }}" required maxlength="40"></div>
                <div><label>Apellidos</label><input name="apellidos" value="{{ old('apellidos') }}" required maxlength="40"></div>
                <div><label>Sexo</label>
                    <select name="sexo" required>
                        <option value="">Selecciona</option>
                        <option value="F" @selected(old('sexo') === 'F')>Femenino</option>
                        <option value="M" @selected(old('sexo') === 'M')>Masculino</option>
                    </select>
                </div>
                <div><label>Estado civil</label>
                    <select name="estciv" required>
                        @foreach (['Soltero','Casado','Divorciado','Viudo','Concubino'] as $ec)
                            <option value="{{ $ec }}" @selected(old('estciv') === $ec)>{{ $ec }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            </div>

            <div class="seccion-form">
            <div class="seccion-tit"><span class="n">2</span><span><b>Contacto</b><small>Datos para avisos y recordatorios</small></span></div>
            <div class="grilla">
                <div><label>Teléfono</label><input name="telefono" value="{{ old('telefono') }}" required maxlength="8" inputmode="numeric"></div>
                <div><label>Correo</label><input type="email" name="correo" value="{{ old('correo') }}" required maxlength="60"></div>
                <div class="ancho-completo"><label>Dirección</label><input name="direccion" value="{{ old('direccion') }}" required maxlength="100"></div>
            </div>
            </div>

            <div class="seccion-form">
            <div class="seccion-tit"><span class="n">3</span><span><b>Consentimiento</b><small>Requisito para crear la ficha (RN07)</small></span></div>
            <div class="rp-consent">
                <div class="ico"><i class="fas fa-shield-halved"></i></div>
                <label>
                    <input type="checkbox" name="privacidad" value="1" required @checked(old('privacidad'))>
                    El paciente acepta el aviso de privacidad y los términos de uso (RN07).
                </label>
            </div>
            </div>

            <div class="form-pie">
            <button type="submit" class="btn principal"><i class="fas fa-user-plus"></i> Registrar paciente</button>
            <a href="{{ route('recepcion.pacientes') }}" class="btn">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
