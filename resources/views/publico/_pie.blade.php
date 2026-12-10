{{-- RF002 / RNF010: botón de emergencia siempre visible + pie del portal público --}}
@php $c = config('clinica'); @endphp
<div class="flotantes">
    <a href="tel:{{ $c['clinica_la_paz']['tel_link'] }}" class="flot flot-emergencia">
        <i class="fas fa-truck-medical"></i> Emergencias 24 h: (2) 2485111
    </a>
    <a href="{{ $c['whatsapp_link'] }}" target="_blank" rel="noopener" class="flot flot-whatsapp" title="WhatsApp {{ $c['whatsapp'] }}" aria-label="WhatsApp {{ $c['whatsapp'] }}">
        <i class="fab fa-whatsapp"></i>
    </a>
    <a href="{{ route('publico.ubicacion') }}" class="flot flot-ubicacion" title="Cómo llegar" aria-label="Cómo llegar">
        <i class="fas fa-location-dot"></i>
    </a>
</div>

<footer id="contacto">
    <div class="footer-content">
        <div>
            <div class="footer-logo"><img src="{{ asset('images/logo-cies.png') }}" alt="Clínica CIES"></div>
            <h4>{{ $c['sede']['nombre'] }}</h4>
            <p>{{ $c['sede']['direccion'] }}</p>
            <p>Tel. {{ $c['sede']['telefono'] }} · Cel. {{ $c['sede']['celular'] }}</p>
            <p><a href="{{ route('publico.ubicacion') }}" style="color: var(--cies-green);">📍 Ver mapa y toda la red en La Paz</a></p>
        </div>
        <div>
            <h4>Horarios · Clínica CIES La Paz</h4>
            @foreach ($c['clinica_la_paz']['horario'] as $dia => $hora)
                <p @if ($dia === 'Emergencias') style="color: #f87171; font-weight: 600;" @endif>{{ $dia }}: {{ $hora }}</p>
            @endforeach
        </div>
        <div>
            <h4>Contacto</h4>
            <p>Línea gratuita: {{ $c['linea_gratuita'] }}</p>
            <p>WhatsApp: {{ $c['whatsapp'] }}</p>
            <p>Emergencias: {{ $c['clinica_la_paz']['telefono'] }}</p>
            <p>{{ $c['correo'] }}</p>
        </div>
        <div>
            <h4>Información</h4>
            <ul>
                <li><a href="{{ route('publico.servicios') }}">Especialidades, horarios y tarifas</a></li>
                <li><a href="{{ route('agendar') }}">Agendar una cita en línea</a></li>
                <li><a href="{{ $c['sitio'] }}" target="_blank" rel="noopener">Sitio oficial cies.org.bo</a></li>
                <li><a href="{{ route('login') }}?privacidad=1">Aviso de privacidad y términos de uso</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; {{ date('Y') }} {{ $c['razon'] }} · {{ $c['lema'] }}
    </div>
</footer>
