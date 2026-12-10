@extends('layouts.admin')

@section('titulo', 'Baja de lote')

@push('head')
<style>
    /* ===== Farmacia · Baja de lote: presentación ===== */
    .bj-form { max-width: 620px; border-top: 4px solid #CC783C; }
    .bj-form .form-pie { margin-top: 10px; }
</style>
@endpush

@section('contenido')
    <div class="encabezado-pagina naranja">
        <div class="enc-ico"><i class="fas fa-arrow-down-wide-short"></i></div>
        <div class="enc-txt">
    <h1>Baja de stock</h1>
    <p class="sub">
        Lote {{ $lote->COD_LOT }} ({{ $lote->NRO_LOT }}) · {{ $lote->DES_MED }} ·
        vence {{ $lote->FECVEN_LOT }} · disponible: {{ $lote->CANDIS_LOT }} uds
    </p>
        </div>
    </div>

    <div class="card formulario bj-form">
        <form method="POST" action="{{ route('farmacia.lotes.baja.guardar', $lote->COD_LOT) }}">
            @csrf
            <label for="cantidad">Cantidad a dar de baja</label>
            <input id="cantidad" type="number" name="cantidad" min="1" max="{{ $lote->CANDIS_LOT }}"
                   value="{{ old('cantidad', $lote->CANDIS_LOT) }}" required>

            <label for="motivo">Motivo</label>
            <select id="motivo" name="motivo" required>
                <option value="">Elige un motivo</option>
                @foreach ($motivos as $m)
                    <option value="{{ $m }}" @selected(old('motivo') === $m)>{{ $m }}</option>
                @endforeach
            </select>

            <div class="form-pie">
            <button type="submit" class="btn principal"><i class="fas fa-check"></i> Confirmar baja</button>
            <a href="{{ route('farmacia.lotes') }}" class="btn"><i class="fas fa-xmark"></i> Cancelar</a>
            </div>
        </form>
    </div>
@endsection