@extends('layouts.admin')

@section('titulo', 'Nuevo usuario')

@section('contenido')
    <div class="encabezado-pagina">
        <div class="enc-ico"><i class="fas fa-user-plus"></i></div>
        <div class="enc-txt">
            <h1>Nuevo usuario</h1>
            <p class="sub">Crea la cuenta de acceso de un empleado. Deberá cambiar la contraseña en su primer ingreso.</p>
        </div>
    </div>

   @if ($empleados->isEmpty())
    <div class="vacio-estado">
        <div class="vacio-ico"><i class="fas fa-user-check"></i></div>
        <h2>Todos los empleados ya tienen usuario</h2>
        <p>No hay empleados sin usuario. Primero hay que registrar al empleado.</p>
        <div class="acc">
            <a href="{{ route('admin.empleados.crear') }}" class="btn principal"><i class="fas fa-user-plus"></i> Registrar empleado</a>
            <a href="{{ route('admin.usuarios') }}" class="btn"><i class="fas fa-arrow-left"></i> Volver</a>
        </div>
    </div>
@else
        <form method="POST" action="{{ route('admin.usuarios.guardar') }}" class="card formulario con-secciones" data-avisos>
            @csrf
            <div class="aviso-faltan" role="alert"><i class="fas fa-circle-exclamation"></i><span>Faltan <b class="n-faltan">0</b> datos por completar. Revisa los campos marcados en rojo.</span></div>

            <div class="seccion-form">
            <div class="seccion-tit"><span class="n">1</span><span><b>Empleado y rol</b></span></div>

            <label for="empleado">Empleado</label>
            <select id="empleado" name="empleado" required>
                <option value="">Selecciona un empleado</option>
                @foreach ($empleados as $e)
                    <option value="{{ $e->COD_EMP }}" @selected(old('empleado') === $e->COD_EMP)>
                        {{ $e->NOM_EMP }} {{ $e->APE_EMP }} · CI {{ $e->CI_EMP }}
                    </option>
                @endforeach
            </select>

            <label for="rol">Rol</label>
            <select id="rol" name="rol" required>
                <option value="">Selecciona un rol</option>
                @foreach ($roles as $r)
                    <option value="{{ $r->COD_ROL }}" @selected(old('rol') === $r->COD_ROL)>{{ $r->DES_ROL }}</option>
                @endforeach
            </select>

            </div>

            <div class="seccion-form">
            <div class="seccion-tit"><span class="n">2</span><span><b>Credenciales de acceso</b></span></div>
            <label for="usuario">Nombre de usuario</label>
            <input type="text" id="usuario" name="usuario" value="{{ old('usuario') }}"
                   maxlength="20" autocomplete="off" required>

            <div class="fila">
                <div>
                    <label for="clave">Contraseña temporal (mínimo 8 caracteres)</label>
                    <input type="password" id="clave" name="clave" autocomplete="new-password" required>
                </div>
                <div>
                    <label for="clave_confirmation">Repite la contraseña temporal</label>
                    <input type="password" id="clave_confirmation" name="clave_confirmation" autocomplete="new-password" required>
                </div>
            </div>
            </div>

            <div class="form-pie">
                <button type="submit" class="btn principal"><i class="fas fa-check"></i> Crear usuario</button>
                <a href="{{ route('admin.usuarios') }}" class="btn">Cancelar</a>
            </div>
        </form>
    @endif
@endsection