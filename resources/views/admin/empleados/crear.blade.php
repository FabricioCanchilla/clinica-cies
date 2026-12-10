@extends('layouts.admin')

@section('titulo', 'Nuevo empleado')

@section('contenido')
    <div class="encabezado-pagina naranja">
        <div class="enc-ico"><i class="fas fa-id-badge"></i></div>
        <div class="enc-txt">
            <h1>Nuevo empleado</h1>
            <p class="sub">Registra al personal. Después podrás crearle su cuenta desde Usuarios.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.empleados.guardar') }}" class="card formulario ancho con-secciones" data-avisos>
        <div class="aviso-faltan" role="alert"><i class="fas fa-circle-exclamation"></i><span>Faltan <b class="n-faltan">0</b> datos por completar. Revisa los campos marcados en rojo.</span></div>
        @include('admin.empleados._form')

        <div class="form-pie">
            <button type="submit" class="btn principal"><i class="fas fa-check"></i> Registrar empleado</button>
            <a href="{{ route('admin.empleados') }}" class="btn">Cancelar</a>
        </div>
    </form>
@endsection