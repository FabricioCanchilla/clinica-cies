{{--
    Filtros reutilizables de una lista: buscador + rango de fechas + exportar a PDF y Excel.
    Parámetros: pref (prefijo de los campos), placeholder, seccion (ancla, opcional),
    exportar (nombre de ruta que acepta ?formato=pdf|xlsx, opcional), exportarParams (parámetros de esa ruta), fechas (false para ocultar el rango).
--}}
@php
    $mostrarFechas = $fechas ?? true;
    $ancla = isset($seccion) ? '#' . $seccion : '';
    $otros = collect(request()->query())->reject(fn ($v, $k) => str_starts_with($k, $pref . '_') || $k === 'formato')->all();
    $propios = request()->only([$pref . '_q', $pref . '_desde', $pref . '_hasta']);
    $activo = collect($propios)->filter()->isNotEmpty();
@endphp
<form method="GET" action="{{ url()->current() }}{{ $ancla }}" class="filtros-lista"
      style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;margin:0 0 14px;">
    @foreach ($otros as $k => $v)
        @if (is_string($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
    @endforeach
    <div>
        <label for="{{ $pref }}_q" style="display:block;font-size:12px;">Buscar</label>
        <input type="search" id="{{ $pref }}_q" name="{{ $pref }}_q" maxlength="60" placeholder="{{ $placeholder }}" value="{{ request($pref . '_q') }}">
    </div>
    @if ($mostrarFechas)
        <div>
            <label for="{{ $pref }}_desde" style="display:block;font-size:12px;">Desde</label>
            <input type="date" id="{{ $pref }}_desde" name="{{ $pref }}_desde" value="{{ request($pref . '_desde') }}">
        </div>
        <div>
            <label for="{{ $pref }}_hasta" style="display:block;font-size:12px;">Hasta</label>
            <input type="date" id="{{ $pref }}_hasta" name="{{ $pref }}_hasta" value="{{ request($pref . '_hasta') }}">
        </div>
    @endif
    <button type="submit" class="btn principal"><i class="fas fa-search"></i> Filtrar</button>
    @if ($activo)
        <a href="{{ url()->current() }}{{ $otros ? '?' . http_build_query($otros) : '' }}{{ $ancla }}" class="btn"><i class="fas fa-eraser"></i> Limpiar</a>
    @endif
    @isset($exportar)
        <a href="{{ route($exportar, ($exportarParams ?? []) + $propios + ['formato' => 'pdf']) }}" target="_blank" class="btn"><i class="fas fa-file-pdf"></i> PDF</a>
        <a href="{{ route($exportar, ($exportarParams ?? []) + $propios + ['formato' => 'xlsx']) }}" class="btn"><i class="fas fa-file-excel"></i> Excel</a>
    @endisset
</form>
