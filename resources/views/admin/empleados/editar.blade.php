@extends('layouts.admin')

@section('titulo', 'Editar empleado')

@section('contenido')
    <div class="encabezado-pagina naranja">
        <div class="enc-ico"><i class="fas fa-user-pen"></i></div>
        <div class="enc-txt">
            <h1>Editar empleado</h1>
            <p class="sub">{{ $empleado->COD_EMP }} · {{ $empleado->NOM_EMP }} {{ $empleado->APE_EMP }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.empleados.actualizar', $empleado->COD_EMP) }}" class="card formulario ancho con-secciones" data-avisos>
        @method('PUT')
        <div class="aviso-faltan" role="alert"><i class="fas fa-circle-exclamation"></i><span>Faltan <b class="n-faltan">0</b> datos por completar. Revisa los campos marcados en rojo.</span></div>
        @include('admin.empleados._form')

        <div class="form-pie">
            <button type="submit" class="btn principal"><i class="fas fa-check"></i> Guardar cambios</button>
            <a href="{{ route('admin.empleados') }}" class="btn">Cancelar</a>
        </div>
    </form>
@endsection