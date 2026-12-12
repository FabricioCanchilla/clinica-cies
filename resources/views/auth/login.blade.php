<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clínica CIES — Portal Institucional y Acceso</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @include('publico._estilos')
    @include('publico._portada-estilos')
</head>
<body class="pt-portada">
    @include('partials.precarga')

    @include('publico._cabecera', ['portada' => true])

    @php
        $c = config('clinica');
        $bs = fn ($n) => 'Bs ' . number_format((float) $n, 0, ',', '.');
        // Solo presentación: el anticipo se muestra con la misma fórmula del sistema (CitaService)
        $pct = (int) config('cies.anticipo_porcentaje');
        $bsAnt = function ($precio) use ($pct) {
            $a = round((float) $precio * $pct / 100, 2);
            return 'Bs ' . number_format($a, fmod($a, 1) ? 2 : 0, ',', '.');
        };
        // Ícono decorativo por especialidad (si no está en la lista, usa el estetoscopio)
        $iconos = [
            'cardiolog' => 'fa-heart-pulse', 'cirug' => 'fa-kit-medical', 'dermatolog' => 'fa-hand-dots', 'endocrinolog' => 'fa-vial',
            'gastroenterolog' => 'fa-notes-medical', 'ginecolog' => 'fa-person-pregnant', 'medicina general' => 'fa-stethoscope',
            'medicina interna' => 'fa-user-doctor', 'odontolog' => 'fa-tooth', 'otorrino' => 'fa-ear-listen', 'pediatr' => 'fa-baby',
            'psicolog' => 'fa-brain', 'psiquiatr' => 'fa-brain', 'traumatolog' => 'fa-bone', 'urolog' => 'fa-droplet',
            'neurolog' => 'fa-brain', 'oftalmolog' => 'fa-eye', 'nutrici' => 'fa-apple-whole', 'neumolog' => 'fa-lungs',
        ];
        $icono = function ($nombre) use ($iconos) {
            $n = mb_strtolower($nombre);
            foreach ($iconos as $clave => $ico) { if (str_contains($n, $clave)) return $ico; }
            return 'fa-stethoscope';
        };
    @endphp

    <!-- HERO PRINCIPAL -->
    <section class="pt-hero" id="inicio">
        <div class="pt-hero-txt">
            <span class="pt-etiqueta"><span class="pt-punto"></span> Salud sexual · Salud reproductiva · Salud integral</span>
            <h1>Tu Salud,<br><span>Nuestra Prioridad</span></h1>
            <p>{{ $c['sede']['nombre'] }} es parte de la red nacional de CIES: {{ $c['red_nacional']['clinicas'] }} clínicas y {{ $c['red_nacional']['policonsultorios'] }} policonsultorios en los {{ $c['red_nacional']['departamentos'] }} departamentos de Bolivia. Agenda tu consulta en línea y paga solo el anticipo.</p>
            <div class="pt-hero-botones">
                <a href="{{ route('agendar') }}" class="pt-btn pt-btn-verde"><i class="fas fa-calendar-plus"></i> Agendar cita</a>
                <a href="{{ route('publico.servicios') }}" class="pt-btn pt-btn-claro" data-explorar="0"><i class="fas fa-stethoscope"></i> Ver especialidades y tarifas <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- COMPROMISOS DE CIES -->
    <div class="pt-compromisos">
        <div class="pt-compromisos-in">
            <div class="pt-comp">
                <div class="pt-comp-ico"><i class="fas fa-user-doctor"></i></div>
                <div><h4>{{ $cifras['medicos'] }} especialistas</h4><p>{{ $cifras['especialidades'] }} especialidades con agenda en línea.</p></div>
            </div>
            <div class="pt-comp">
                <div class="pt-comp-ico"><i class="fas fa-user-shield"></i></div>
                <div><h4>Confidencialidad</h4><p>Tu historia clínica solo la ve quien te atiende.</p></div>
            </div>
            <div class="pt-comp">
                <div class="pt-comp-ico"><i class="fas fa-clock"></i></div>
                <div><h4>Emergencias 24 h</h4><p>Clínica CIES La Paz · {{ $c['clinica_la_paz']['telefono'] }}</p></div>
            </div>
            <div class="pt-comp">
                <div class="pt-comp-ico"><i class="fas fa-hand-holding-dollar"></i></div>
                <div><h4>Precios accesibles</h4><p>Atención con calidad y calidez.</p></div>
            </div>
        </div>
    </div>

    <!-- CONOCE CIES: accesos a la pantalla desplegable -->
    <section class="pt-lanzador">
        <div class="pt-lanz-cab">
            <div>
                <span class="pt-etiqueta"><span class="pt-punto"></span> Conoce CIES</span>
                <h2>Todo lo que necesitas, <span>en un solo lugar</span></h2>
                <p>Explora nuestras especialidades, quiénes somos, nuestros proyectos y cómo llegar. Avanza con la flecha derecha.</p>
            </div>
            <a href="{{ route('publico.servicios') }}" class="pt-btn pt-btn-verde" data-explorar="0">Explorar CIES <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="pt-mosaico">
            <a href="{{ route('publico.servicios') }}" class="pt-mos" data-explorar="0" style="background-image:url('{{ asset('images/portada-quirofano.jpg') }}')">
                <span class="pt-mos-num">01</span>
                <div class="pt-mos-pie"><div><h3>Especialidades</h3><small>{{ $especialidades->count() }} especialidades y tarifas</small></div><span class="pt-mos-flecha"><i class="fas fa-arrow-right"></i></span></div>
            </a>
            <a href="{{ route('publico.nosotros') }}" class="pt-mos" data-explorar="1" style="background-image:url('{{ asset('images/portada-sala-espera.jpg') }}')">
                <span class="pt-mos-num">02</span>
                <div class="pt-mos-pie"><div><h3>Quiénes somos</h3><small>Historia y misión</small></div><span class="pt-mos-flecha"><i class="fas fa-arrow-right"></i></span></div>
            </a>
            <a href="{{ route('publico.investigacion') }}" class="pt-mos" data-explorar="2" style="background-image:url('{{ asset('images/portada-internacion.jpg') }}')">
                <span class="pt-mos-num">03</span>
                <div class="pt-mos-pie"><div><h3>Investigación</h3><small>{{ count($c['proyectos']) }} proyectos vigentes</small></div><span class="pt-mos-flecha"><i class="fas fa-arrow-right"></i></span></div>
            </a>
            <a href="{{ route('publico.ubicacion') }}" class="pt-mos mapa" data-explorar="3">
                <div class="pt-mos-patron"></div><div class="pt-mos-pin"><i class="fas fa-location-dot"></i></div>
                <span class="pt-mos-num">04</span>
                <div class="pt-mos-pie"><div><h3>Ubicación</h3><small>{{ $c['sede']['nombre'] }}</small></div><span class="pt-mos-flecha"><i class="fas fa-arrow-right"></i></span></div>
            </a>
        </div>
    </section>

    @include('publico._pie')

    <!-- PANTALLA DESPLEGABLE: Especialidades → Quiénes somos → Investigación → Ubicación -->
    <div class="pt-exp" id="ptExp" aria-hidden="true">
        <div class="pt-exp-barra">
            <img src="{{ asset('images/logo-cies.png') }}" alt="Clínica CIES">
            <div class="pt-pasos">
                <button type="button" class="pt-paso" data-paso="0"><span class="pt-paso-n">1</span><span class="pt-paso-t">Especialidades</span></button>
                <button type="button" class="pt-paso" data-paso="1"><span class="pt-paso-n">2</span><span class="pt-paso-t">Quiénes somos</span></button>
                <button type="button" class="pt-paso" data-paso="2"><span class="pt-paso-n">3</span><span class="pt-paso-t">Investigación</span></button>
                <button type="button" class="pt-paso" data-paso="3"><span class="pt-paso-n">4</span><span class="pt-paso-t">Ubicación</span></button>
            </div>
            <button type="button" class="pt-x" id="ptCerrar" aria-label="Cerrar"><i class="fas fa-xmark"></i></button>
        </div>
        <div class="pt-progreso"><div id="ptBarra"></div></div>

        <div class="pt-escena">
            <button type="button" class="pt-flecha izq" id="ptAnt" aria-label="Anterior" hidden><i class="fas fa-arrow-left"></i></button>
            <button type="button" class="pt-flecha der" id="ptSig" aria-label="Siguiente"><i class="fas fa-arrow-right"></i></button>

            <div class="pt-pista" id="ptPista">
                <!-- 1. ESPECIALIDADES -->
                <section class="pt-lamina" style="--pt-img:url('{{ asset('images/portada-quirofano.jpg') }}')">
                    <div class="pt-fondo"></div>
                    <div class="pt-lam-in">
                        <div class="pt-lam-cab">
                            <span class="pt-etiqueta blanca"><span class="pt-punto"></span> 01 · Nuestras especialidades</span>
                            <h2>Especialidades en <span>{{ $c['sede']['nombre'] }}</span></h2>
                            <p>Precio de la consulta y especialistas. Agenda en línea con un <strong>anticipo del {{ $pct }} %</strong>.</p>
                        </div>
                        <div class="pt-herr">
                            <label class="pt-buscar"><i class="fas fa-magnifying-glass"></i><input id="ptBuscar" type="search" placeholder="Buscar especialidad o médico…"></label>
                            <div class="pt-chips">
                                <button type="button" class="pt-chip activo" data-filtro="todas">Todas</button>
                                <button type="button" class="pt-chip" data-filtro="economica">Hasta Bs 100</button>
                                <button type="button" class="pt-chip" data-filtro="varios">Varios especialistas</button>
                            </div>
                        </div>
                        <div class="pt-grilla" id="ptGrilla">
                            @foreach ($especialidades as $e)
                                @php $n = $e->MEDICOS->count(); @endphp
                                <button type="button" class="pt-esp c{{ $loop->index % 3 + 1 }}"
                                        data-buscar="{{ mb_strtolower($e->DES_ESP . ' ' . $e->MEDICOS->map(fn ($m) => $m->TIT_EMP . ' ' . $m->APE_EMP)->implode(' ')) }}"
                                        data-precio="{{ (float) $e->PRECIO }}" data-medicos="{{ $n }}">
                                    <div class="pt-esp-sup">
                                        <div class="pt-esp-ico"><i class="fas {{ $icono($e->DES_ESP) }}"></i></div>
                                        <div><h3>{{ $e->DES_ESP }}</h3><div class="pt-esp-med"><i class="fas fa-user-doctor"></i> {{ $n }} {{ $n === 1 ? 'especialista' : 'especialistas' }}</div></div>
                                    </div>
                                    <div class="pt-esp-inf">
                                        <div class="pt-precio"><small>Consulta</small>@if ($e->PRECIO)<b><em>Bs</em>{{ number_format((float) $e->PRECIO, 0, ',', '.') }}</b>@else<b style="font-size:15px">Consultar</b>@endif</div>
                                        <span class="pt-ver">Ver detalle <i class="fas fa-arrow-right"></i></span>
                                    </div>
                                    {{-- Datos para el panel de detalle (ocultos) --}}
                                    <div class="pt-datos">
                                        <span data-campo="precio">{{ $e->PRECIO ? $bs($e->PRECIO) : 'Consultar' }}</span>
                                        <span data-campo="anticipo">{{ $e->PRECIO ? $bsAnt($e->PRECIO) : '—' }}</span>
                                        <div data-campo="medicos">
                                            @forelse ($e->MEDICOS as $m)
                                                <div class="pt-medico"><div class="pt-av">{{ mb_strtoupper(mb_substr($m->APE_EMP, 0, 1)) }}</div>
                                                    <div><strong>{{ $m->TIT_EMP }} {{ $m->APE_EMP }}</strong><span>{{ $e->DES_ESP }}</span></div></div>
                                            @empty
                                                <p style="color:#55625B;font-size:14px;">Sin especialistas asignados por ahora.</p>
                                            @endforelse
                                        </div>
                                    </div>
                                </button>
                            @endforeach
                            <div class="pt-vacio" id="ptVacio">No encontramos especialidades con ese nombre.</div>
                        </div>
                        <div class="pt-centro"><a class="pt-btn pt-btn-claro" href="{{ route('publico.servicios') }}">Ver médicos, horarios, laboratorio e imagenología <i class="fas fa-arrow-right"></i></a></div>
                    </div>
                </section>

                <!-- 2. QUIÉNES SOMOS -->
                <section class="pt-lamina" style="--pt-img:url('{{ asset('images/portada-sala-espera.jpg') }}')">
                    <div class="pt-fondo"></div>
                    <div class="pt-lam-in">
                        <div class="pt-lam-cab">
                            <span class="pt-etiqueta blanca"><span class="pt-punto"></span> 02 · Quiénes somos</span>
                            <h2>Quiénes <span>somos</span></h2>
                            <p>{{ $c['razon'] }}</p>
                        </div>
                        <div class="pt-cifras">
                            <div class="pt-cifra"><b>{{ $c['red_nacional']['departamentos'] }}</b><span>departamentos</span></div>
                            <div class="pt-cifra"><b>{{ $c['red_nacional']['clinicas'] + $c['red_nacional']['policonsultorios'] }}</b><span>clínicas y policonsultorios</span></div>
                            <div class="pt-cifra"><b>{{ $c['red_nacional']['umosas'] }}</b><span>unidades móviles</span></div>
                            <div class="pt-cifra"><b>+{{ $c['red_nacional']['comunidades'] }}</b><span>comunidades rurales</span></div>
                        </div>
                        <div class="pt-dos">
                            <article class="pt-info">
                                <div class="pt-info-ico"><i class="fas fa-book-open"></i></div>
                                <span class="pt-info-tag">Historia</span>
                                <h3>Nacimos de los Consultorios Populares de Salud</h3>
                                <p>Un grupo de mujeres comprometidas con los derechos y la salud sexual y salud reproductiva inició CIES en La Paz, El Alto, Oruro y Potosí. Hoy la red llega a los {{ $c['red_nacional']['departamentos'] }} departamentos, con {{ $c['red_nacional']['umosas'] }} unidades móviles que recorren más de {{ $c['red_nacional']['comunidades'] }} comunidades rurales.</p>
                                <a class="pt-btn pt-btn-verde" href="{{ route('publico.nosotros') }}">Conoce nuestra historia <i class="fas fa-arrow-right"></i></a>
                            </article>
                            <article class="pt-info n">
                                <div class="pt-info-ico"><i class="fas fa-hand-holding-heart"></i></div>
                                <span class="pt-info-tag">Misión</span>
                                <h3>Derechos y salud integral</h3>
                                <p>{{ $c['mision'] }}</p>
                                <a class="pt-btn pt-btn-naranja" href="{{ route('publico.nosotros') }}">Misión, visión y valores <i class="fas fa-arrow-right"></i></a>
                            </article>
                        </div>
                    </div>
                </section>

                <!-- 3. INVESTIGACIÓN E IMPACTO SOCIAL -->
                <section class="pt-lamina" style="--pt-img:url('{{ asset('images/portada-internacion.jpg') }}')">
                    <div class="pt-fondo"></div>
                    <div class="pt-lam-in">
                        <div class="pt-lam-cab">
                            <span class="pt-etiqueta blanca"><span class="pt-punto"></span> 03 · Investigación</span>
                            <h2>Investigación e <span>impacto social</span></h2>
                            <p>{{ count($c['proyectos']) }} proyectos vigentes con instituciones aliadas</p>
                        </div>
                        <div class="pt-proyectos">
                            @foreach (array_slice($c['proyectos'], 0, 3) as [$inst, $proy, $ubi, $pub])
                                <article class="pt-proy">
                                    <span class="pt-socio">{{ $inst }}</span>
                                    <h3>{{ $proy }}</h3>
                                    <div class="pt-dato"><i class="fas fa-location-dot"></i>{{ $ubi }}</div>
                                    <div class="pt-dato"><i class="fas fa-users"></i>{{ $pub }}</div>
                                </article>
                            @endforeach
                        </div>
                        <div class="pt-centro"><a class="pt-btn pt-btn-verde" href="{{ route('publico.investigacion') }}">Ver todos los proyectos y el perfil de atención <i class="fas fa-arrow-right"></i></a></div>
                    </div>
                </section>

                <!-- 4. UBICACIÓN Y CONTACTO (RF002 / RF004: mapa sin iniciar sesión) -->
                <section class="pt-lamina" style="--pt-img:url('{{ asset('images/clinica-cies.png') }}')">
                    <div class="pt-fondo"></div>
                    <div class="pt-lam-in">
                        <div class="pt-lam-cab">
                            <span class="pt-etiqueta blanca"><span class="pt-punto"></span> 04 · Ubicación</span>
                            <h2>Ubicación y <span>contacto</span></h2>
                            <p>Te esperamos en {{ $c['sede']['nombre'] }}.</p>
                        </div>
                        <div class="pt-ubic">
                            <div class="pt-mapa">
                                <iframe title="Mapa de {{ $c['sede']['nombre'] }}" loading="lazy" data-src="{{ $c['sede']['mapa'] }}" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            <aside class="pt-contacto">
                                <h3>Clínica {{ $c['sede']['nombre'] }}</h3>
                                <div class="pt-fila"><div class="pt-fila-ico"><i class="fas fa-location-dot"></i></div><div><small>Dirección</small><b>{{ $c['sede']['direccion'] }}</b></div></div>
                                <div class="pt-fila"><div class="pt-fila-ico"><i class="fas fa-phone"></i></div><div><small>Teléfono · Celular</small><b>{{ $c['sede']['telefono'] }} · {{ $c['sede']['celular'] }}</b></div></div>
                                <div class="pt-fila r"><div class="pt-fila-ico"><i class="fas fa-truck-medical"></i></div><div><small>Emergencias 24 h</small><b>{{ $c['clinica_la_paz']['telefono'] }}</b></div></div>
                                <div class="pt-contacto-btns">
                                    <a class="pt-btn pt-btn-verde" href="{{ $c['sede']['mapa_link'] }}" target="_blank" rel="noopener" data-sin-carga><i class="fas fa-diamond-turn-right"></i> Cómo llegar</a>
                                    <a class="pt-btn pt-btn-borde-naranja" href="{{ route('publico.ubicacion') }}"><i class="fas fa-map-location-dot"></i> Ver los {{ count($c['red_la_paz']) }} puntos de la red</a>
                                </div>
                            </aside>
                        </div>
                    </div>
                </section>
            </div>

            <div class="pt-exp-pie">
                <span class="pt-estado" id="ptEstado"></span>
                <div class="pt-exp-pie-acc">
                    <button type="button" class="pt-btn pt-btn-sm pt-btn-claro" id="ptAnt2"><i class="fas fa-arrow-left"></i> Anterior</button>
                    <button type="button" class="pt-btn pt-btn-sm pt-btn-verde" id="ptSig2"></button>
                </div>
            </div>

            <div class="pt-velo" id="ptVelo"></div>
            <aside class="pt-det" id="ptDet" aria-hidden="true">
                <div class="pt-det-cab">
                    <button type="button" class="pt-x" id="ptCerrarDet" aria-label="Cerrar"><i class="fas fa-xmark"></i></button>
                    <div class="pt-det-ico" id="ptDetIco"></div>
                    <h3 id="ptDetNombre"></h3>
                </div>
                <div class="pt-det-cuerpo">
                    <div class="pt-tit">Costo de la consulta</div>
                    <div class="pt-costos">
                        <div class="pt-costo"><small>Consulta</small><b id="ptDetPrecio"></b></div>
                        <div class="pt-costo n"><small>Anticipo en línea ({{ $pct }} %)</small><b id="ptDetAnticipo"></b></div>
                    </div>
                    <div class="pt-tit">Especialistas</div>
                    <div id="ptDetMedicos"></div>
                </div>
                <div class="pt-det-pie"><button type="button" class="pt-btn pt-btn-claro" id="ptVolverDet"><i class="fas fa-arrow-left"></i> Volver a especialidades</button></div>
            </aside>
        </div>
    </div>

    <!-- MODAL DE INICIO DE SESIÓN -->
    <div class="modal" id="loginModal">
        <div class="modal-box">
            <button class="close-btn" onclick="closeLoginModal()">&times;</button>
            <img src="{{ asset('images/logo-cies.png') }}" alt="Clínica CIES" class="modal-logo">
            <h2 style="font-size: 22px; color: #0f172a; margin-bottom: 4px; font-weight: 700;">Iniciar Sesión</h2>
            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Accede a tus citas e historial médico institucional</p>

            @if (request('acceso') === 'agendar')
                <div class="aviso-acceso"><i class="fas fa-calendar-plus"></i> Para agendar tu cita inicia sesión con tu cuenta de paciente. ¿Primera vez? Crea tu cuenta con tu CI y te llevamos directo al formulario de la cita.</div>
            @endif
            @if (session('ok'))
                <div class="error-box" style="background: #eef5f0; color: #3b6449; border-color: #c9ddd0;">{{ session('ok') }}</div>
            @endif
            @if ($errors->any())
                <div class="error-box">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <label>Correo, CI o Código de Paciente</label>
                <input type="text" name="usuario" value="{{ old('usuario') }}" placeholder="Ej. usuario@correo.com o CI" required autofocus>

                <label>Contraseña</label>
                <input type="password" name="contrasena" placeholder="••••••••" required>

                <div style="display: flex; justify-content: space-between; margin-bottom: 16px; font-size: 12px;">
                    <a href="{{ route('password.request') }}" style="color: var(--cies-green); text-decoration: none;">¿Olvidaste tu contraseña?</a>
                    <a href="#" style="color: var(--cies-green); text-decoration: none;">¿Olvidaste tu usuario?</a>
                </div>

                <button type="submit" class="btn-submit-main">Ingresar al Sistema</button>
            </form>

            <hr style="border:0; border-top:1px solid #e2e8f0; margin:18px 0;">

            <div style="text-align: center;">
                <p style="font-size: 13px; color: #64748b; margin-bottom: 6px;">¿Eres paciente nuevo?</p>
                <button type="button" onclick="switchToRegister()" style="background: #f1f5f9; color: var(--cies-green); border: 1px solid #cbd5e1; padding: 10px; width: 100%; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer;">Crear Cuenta (Registro de Paciente)</button>
            </div>
        </div>
    </div>

    <!-- MODAL DE REGISTRO DE PACIENTE NUEVO (RF003 / RN07) -->
    @php $rerr = $errors->getBag('registro'); @endphp
    <div class="modal" id="registerModal">
        <div class="modal-box" style="max-width: 620px; max-height: 92vh; overflow-y: auto;">
            <button class="close-btn" onclick="closeRegisterModal()">&times;</button>
            <img src="{{ asset('images/logo-cies.png') }}" alt="Clínica CIES" class="modal-logo">
            <h2 style="font-size: 22px; color: #0f172a; margin-bottom: 4px; font-weight: 700;">Crear Cuenta de Paciente</h2>
            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Regístrate para gestionar tus citas médicas. Tu usuario será tu número de CI.</p>

            @if ($rerr->any())
                <div class="error-box">{{ $rerr->count() > 1 ? 'Revisa los campos marcados en rojo.' : $rerr->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register') }}" id="formRegistro" novalidate autocomplete="off">
                @csrf
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 0 14px;">
                    <div><label>Número de CI</label>
                        <input type="text" name="ci" value="{{ old('ci') }}" required minlength="5" maxlength="10" pattern="[0-9]{5,10}" inputmode="numeric" autocomplete="off" placeholder="Ej. 1234567" @class(['reg-mal' => $rerr->has('ci')])>@error('ci', 'registro')<small class="reg-err">{{ $message }}</small>@enderror</div>
                    <div><label>Fecha de nacimiento</label>
                        <input type="date" name="fecnac" value="{{ old('fecnac') }}" required min="{{ now()->subYears(120)->toDateString() }}" max="{{ now()->subDay()->toDateString() }}" autocomplete="bday" @class(['reg-mal' => $rerr->has('fecnac')])>@error('fecnac', 'registro')<small class="reg-err">{{ $message }}</small>@enderror</div>
                    <div><label>Nombres</label>
                        <input type="text" name="nombres" value="{{ old('nombres') }}" required minlength="2" maxlength="40" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]{2,40}" autocomplete="given-name" placeholder="Ej. Juan Carlos" @class(['reg-mal' => $rerr->has('nombres')])>@error('nombres', 'registro')<small class="reg-err">{{ $message }}</small>@enderror</div>
                    <div><label>Apellidos</label>
                        <input type="text" name="apellidos" value="{{ old('apellidos') }}" required minlength="2" maxlength="40" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]{2,40}" autocomplete="family-name" placeholder="Ej. Pérez Mamani" @class(['reg-mal' => $rerr->has('apellidos')])>@error('apellidos', 'registro')<small class="reg-err">{{ $message }}</small>@enderror</div>
                    <div><label>Sexo</label>
                        <select name="sexo" required @class(['reg-select', 'reg-mal' => $rerr->has('sexo')])>
                            <option value="">Selecciona</option>
                            <option value="F" @selected(old('sexo')==='F')>Femenino</option>
                            <option value="M" @selected(old('sexo')==='M')>Masculino</option>
                        </select>@error('sexo', 'registro')<small class="reg-err">{{ $message }}</small>@enderror</div>
                    <div><label>Estado civil</label>
                        <select name="estciv" required @class(['reg-select', 'reg-mal' => $rerr->has('estciv')])>
                            <option value="">Selecciona</option>
                            @foreach (['Soltero','Casado','Divorciado','Viudo','Concubino'] as $ec)
                                <option value="{{ $ec }}" @selected(old('estciv')===$ec)>{{ $ec }}</option>
                            @endforeach
                        </select>@error('estciv', 'registro')<small class="reg-err">{{ $message }}</small>@enderror</div>
                    <div><label>Teléfono / celular</label>
                        <input type="text" name="telefono" value="{{ old('telefono') }}" required minlength="7" maxlength="8" pattern="[67][0-9]{7}|[234][0-9]{6}" inputmode="numeric" autocomplete="tel-national" placeholder="Ej. 71234567" @class(['reg-mal' => $rerr->has('telefono')])>@error('telefono', 'registro')<small class="reg-err">{{ $message }}</small>@enderror</div>
                    <div><label>Correo electrónico</label>
                        <input type="email" name="correo" value="{{ old('correo') }}" required maxlength="60" autocomplete="email" placeholder="correo@ejemplo.com" @class(['reg-mal' => $rerr->has('correo')])>@error('correo', 'registro')<small class="reg-err">{{ $message }}</small>@enderror</div>
                    <div style="grid-column: 1 / -1;"><label>Dirección</label>
                        <input type="text" name="direccion" value="{{ old('direccion') }}" required minlength="5" maxlength="100" autocomplete="street-address" placeholder="Zona, calle y número" @class(['reg-mal' => $rerr->has('direccion')])>@error('direccion', 'registro')<small class="reg-err">{{ $message }}</small>@enderror</div>
                    <div><label>Contraseña</label>
                        <input type="password" name="clave" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="Mínimo 8 caracteres" @class(['reg-mal' => $rerr->has('clave')])>@error('clave', 'registro')<small class="reg-err">{{ $message }}</small>@enderror<small class="reg-ayuda">Al menos 8 caracteres, con letras y números.</small></div>
                    <div><label>Confirmar contraseña</label>
                        <input type="password" name="clave_confirmation" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="••••••••"></div>
                </div>

                <div style="display: flex; gap: 8px; align-items: flex-start; margin-bottom: 8px; font-size: 12px; color: #475569;">
                    <input type="checkbox" name="privacidad" value="1" required style="width:auto; margin-top:2px;" @checked(old('privacidad'))>
                    <span>Acepto el <a href="#" onclick="openPrivacyModal(); return false;" style="color: var(--cies-green); font-weight:600;">Aviso de Privacidad</a> y autorizo el tratamiento confidencial de mis datos de salud.</span>
                </div>
                @error('privacidad', 'registro')<small class="reg-err">{{ $message }}</small>@enderror
                <div style="display: flex; gap: 8px; align-items: flex-start; margin-bottom: 16px; font-size: 12px; color: #475569;">
                    <input type="checkbox" name="terminos" value="1" required style="width:auto; margin-top:2px;" @checked(old('terminos'))>
                    <span>Acepto los <a href="#" onclick="openPrivacyModal(); return false;" style="color: var(--cies-green); font-weight:600;">Términos y Condiciones de Uso</a>.</span>
                </div>
                @error('terminos', 'registro')<small class="reg-err">{{ $message }}</small>@enderror

                <button type="submit" class="btn-submit-main">Registrar Paciente</button>
            </form>
        </div>
    </div>

    <!-- AVISO DE PRIVACIDAD Y TÉRMINOS DE USO -->
    <div class="modal" id="privacyModal" style="z-index: 300;">
        <div class="modal-box" style="max-width: 560px; max-height: 85vh; overflow-y: auto; font-size: 13px; color: #334155; line-height: 1.6;">
            <button class="close-btn" onclick="closePrivacyModal()">&times;</button>
            <h2 style="font-size: 20px; color: #0f172a; margin-bottom: 10px; font-weight: 700;">Aviso de Privacidad y Términos de Uso</h2>
            <p><strong>Tratamiento de datos de salud.</strong> La Clínica CIES registra tus datos personales y de salud solo para la atención médica, el agendamiento de citas, los cobros y las notificaciones del servicio. Los datos clínicos son confidenciales y solo los consulta el personal autorizado según su rol.</p>
            <p style="margin-top:8px;"><strong>Trazabilidad.</strong> Los accesos a tu expediente y las operaciones sobre tu cuenta quedan registrados en un historial de auditoría de solo lectura.</p>
            <p style="margin-top:8px;"><strong>Verificación.</strong> Los pagos y las entregas de insumos se confirman con firma digital y un código OTP enviado a tu correo.</p>
            <p style="margin-top:8px;"><strong>Uso de la cuenta.</strong> Tu cuenta es personal. Eres responsable de mantener tu contraseña en reserva. La sesión se cierra tras 15 minutos de inactividad.</p>
            <button type="button" class="btn-submit-main" style="margin-top:16px;" onclick="closePrivacyModal()">Entendido</button>
        </div>
    </div>

    <script>
        function openLoginModal() {
            document.getElementById('loginModal').style.display = 'flex';
        }
        function closeLoginModal() {
            document.getElementById('loginModal').style.display = 'none';
        }
        function openRegisterModal() {
            document.getElementById('registerModal').style.display = 'flex';
        }
        function closeRegisterModal() {
            document.getElementById('registerModal').style.display = 'none';
        }
        function openPrivacyModal() { document.getElementById('privacyModal').style.display = 'flex'; }
        function closePrivacyModal() { document.getElementById('privacyModal').style.display = 'none'; }
        function switchToRegister() {
            closeLoginModal();
            openRegisterModal();
        }
        window.onclick = function(event) {
            const loginModal = document.getElementById('loginModal');
            const registerModal = document.getElementById('registerModal');
            if (event.target === loginModal) { closeLoginModal(); }
            if (event.target === registerModal) { closeRegisterModal(); }
            if (event.target === document.getElementById('privacyModal')) { closePrivacyModal(); }
        }

        // Si el servidor devolvió errores o un aviso, se reabre el modal que corresponde
        @if (request('acceso'))
            openLoginModal();
        @elseif (request('privacidad'))
            openPrivacyModal();
        @endif
        @if ($errors->getBag('registro')->any())
            openRegisterModal();
        @elseif ($errors->any() || session('ok'))
            openLoginModal();
        @endif
    </script>
    <style>
        #registerModal .reg-err { display: block; color: #b42318; font-size: 12px; font-weight: 600; margin: -10px 0 12px; line-height: 1.35; }
        #registerModal .reg-ayuda { display: block; color: #64748b; font-size: 11.5px; margin: -10px 0 12px; }
        #registerModal .reg-err:not([style*="none"]) + .reg-ayuda { display: none; }
        #registerModal input.reg-mal, #registerModal select.reg-mal { border-color: #d92d20 !important; background: #fff6f5 !important; box-shadow: 0 0 0 3px rgba(217,45,32,.12) !important; }
        #registerModal input.reg-bien, #registerModal select.reg-bien { border-color: #4c7d5f !important; }
    </style>
    <script>
    // Validación del registro en el navegador (la validación definitiva la hace el servidor en RegistroController)
    (function () {
        const f = document.getElementById('formRegistro');
        if (!f) return;
        const hoy = new Date(); hoy.setHours(0, 0, 0, 0);
        const letras = /^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]+$/;
        const reglas = {
            ci:        v => !v ? 'Escribe tu número de CI.' : (!/^[0-9]{5,10}$/.test(v) ? 'El CI debe tener solo números, entre 5 y 10 dígitos.' : ''),
            fecnac:    v => {
                if (!v) return 'Indica tu fecha de nacimiento.';
                const d = new Date(v + 'T00:00:00'), min = new Date(hoy); min.setFullYear(min.getFullYear() - 120);
                if (isNaN(d)) return 'La fecha de nacimiento no es válida.';
                if (d >= hoy) return 'La fecha de nacimiento debe ser anterior a hoy.';
                return d <= min ? 'La fecha de nacimiento no es válida (más de 120 años).' : '';
            },
            nombres:   v => !v ? 'Escribe tus nombres.' : (v.length < 2 ? 'Los nombres deben tener al menos 2 letras.' : (!letras.test(v) ? 'Los nombres solo pueden tener letras y espacios (sin puntos, comas ni números).' : '')),
            apellidos: v => !v ? 'Escribe tus apellidos.' : (v.length < 2 ? 'Los apellidos deben tener al menos 2 letras.' : (!letras.test(v) ? 'Los apellidos solo pueden tener letras y espacios (sin puntos, comas ni números).' : '')),
            sexo:      v => !v ? 'Selecciona el sexo.' : '',
            estciv:    v => !v ? 'Selecciona el estado civil.' : '',
            telefono:  v => !v ? 'Escribe tu teléfono o celular.' : (!/^([67][0-9]{7}|[234][0-9]{6})$/.test(v) ? 'Celular de 8 dígitos (empieza en 6 o 7) o teléfono fijo de 7 dígitos (empieza en 2, 3 o 4).' : ''),
            correo:    v => !v ? 'Escribe tu correo electrónico.' : (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? 'El correo no es válido (ejemplo: nombre@correo.com).' : ''),
            direccion: v => !v ? 'Escribe tu dirección.' : (v.length < 5 ? 'La dirección debe tener al menos 5 caracteres.' : (!/[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]/.test(v) ? 'La dirección debe incluir el nombre de la zona o la calle.' : '')),
            clave:     v => {
                if (!v) return 'Escribe una contraseña.';
                if (v.length < 8) return 'La contraseña debe tener al menos 8 caracteres.';
                if (!/[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]/.test(v)) return 'La contraseña debe tener al menos una letra.';
                if (!/[0-9]/.test(v)) return 'La contraseña debe tener al menos un número.';
                return v === f.ci.value.trim() ? 'La contraseña no puede ser igual a tu CI.' : '';
            },
            clave_confirmation: v => !v ? 'Repite la contraseña.' : (v !== f.clave.value ? 'La confirmación no coincide con la contraseña.' : ''),
            privacidad: (v, el) => el.checked ? '' : 'Debes aceptar el aviso de privacidad.',
            terminos:   (v, el) => el.checked ? '' : 'Debes aceptar los términos de uso.',
        };
        function marcar(nombre) {
            const el = f.elements[nombre]; if (!el) return true;
            const msg = reglas[nombre]((el.value || '').trim(), el);
            const caja = el.type === 'checkbox' ? el.parentElement : el;
            let s = caja.nextElementSibling;
            if (!s || !s.classList.contains('reg-err')) {
                s = document.createElement('small'); s.className = 'reg-err'; caja.after(s);
            }
            s.textContent = msg; s.style.display = msg ? '' : 'none';
            if (el.type !== 'checkbox') { el.classList.toggle('reg-mal', !!msg); el.classList.toggle('reg-bien', !msg); }
            return !msg;
        }
        // Solo números en CI y teléfono
        ['ci', 'telefono'].forEach(n => f.elements[n].addEventListener('input', e => { e.target.value = e.target.value.replace(/\D/g, ''); }));
        // Nombres y apellidos: solo letras y espacios (se quitan puntos, comas, números y otros signos al escribir o pegar)
        ['nombres', 'apellidos'].forEach(n => f.elements[n].addEventListener('input', e => { e.target.value = e.target.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]/g, ''); }));
        Object.keys(reglas).forEach(n => {
            const el = f.elements[n]; if (!el) return;
            const tocado = () => el.dataset.tocado = '1';
            el.addEventListener('blur', () => { tocado(); marcar(n); });
            el.addEventListener('change', () => { tocado(); marcar(n); });
            el.addEventListener('input', () => { if (el.dataset.tocado) marcar(n); if (n === 'clave' && f.clave_confirmation.dataset.tocado) marcar('clave_confirmation'); });
        });
        f.addEventListener('submit', e => {
            const malos = Object.keys(reglas).filter(n => !marcar(n));
            if (malos.length) {
                e.preventDefault();
                const el = f.elements[malos[0]]; el.focus({ preventScroll: true }); el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    })();
    </script>

    <script>
    // Portada: pantalla desplegable "Conoce CIES". Solo interfaz (no envía datos ni cambia rutas).
    // Sin JavaScript, los enlaces con data-explorar llevan a su página normal (Servicios, Nosotros, etc.).
    (function () {
        const exp = document.getElementById('ptExp');
        if (!exp) return;
        const $ = id => document.getElementById(id);
        const pasos = [...exp.querySelectorAll('.pt-paso')];
        const laminas = [...exp.querySelectorAll('.pt-lamina')];
        const nombres = ['Especialidades', 'Quiénes somos', 'Investigación', 'Ubicación'];
        let paso = 0;

        function ir(n) {
            paso = Math.max(0, Math.min(3, n));
            $('ptPista').style.transform = 'translateX(-' + (paso * 100) + '%)';
            $('ptBarra').style.width = ((paso + 1) * 25) + '%';
            pasos.forEach((p, i) => { p.classList.toggle('activo', i === paso); p.classList.toggle('hecho', i < paso); });
            $('ptAnt').hidden = paso === 0;
            $('ptSig').hidden = paso === 3;
            $('ptAnt2').style.visibility = paso === 0 ? 'hidden' : 'visible';
            $('ptSig2').innerHTML = paso < 3 ? 'Siguiente: ' + nombres[paso + 1] + ' <i class="fas fa-arrow-right"></i>' : 'Terminar <i class="fas fa-check"></i>';
            $('ptEstado').innerHTML = 'Paso <b>' + (paso + 1) + ' de 4</b> · ' + nombres[paso];
            laminas[paso].scrollTop = 0;
            if (paso === 3) {   // el mapa se carga recién al llegar a Ubicación
                const mapa = laminas[3].querySelector('iframe[data-src]');
                if (mapa && !mapa.src) mapa.src = mapa.dataset.src;
            }
        }
        function abrir(n) { exp.classList.add('abierto'); exp.setAttribute('aria-hidden', 'false'); document.body.classList.add('pt-exp-abierto'); ir(n); }
        function cerrar() { cerrarDet(); exp.classList.remove('abierto'); exp.setAttribute('aria-hidden', 'true'); document.body.classList.remove('pt-exp-abierto'); }

        document.querySelectorAll('[data-explorar]').forEach(el => el.addEventListener('click', e => { e.preventDefault(); abrir(+el.dataset.explorar); }));
        pasos.forEach(p => p.addEventListener('click', () => ir(+p.dataset.paso)));
        $('ptSig').onclick = () => ir(paso + 1);
        $('ptAnt').onclick = () => ir(paso - 1);
        $('ptAnt2').onclick = () => ir(paso - 1);
        $('ptSig2').onclick = () => paso < 3 ? ir(paso + 1) : cerrar();
        $('ptCerrar').onclick = cerrar;

        // Panel de detalle de una especialidad
        function abrirDet(tarjeta) {
            const d = campo => tarjeta.querySelector('.pt-datos [data-campo="' + campo + '"]');
            $('ptDetIco').innerHTML = tarjeta.querySelector('.pt-esp-ico').innerHTML;
            $('ptDetNombre').textContent = tarjeta.querySelector('h3').textContent;
            $('ptDetPrecio').textContent = d('precio').textContent.trim();
            $('ptDetAnticipo').textContent = d('anticipo').textContent.trim();
            $('ptDetMedicos').innerHTML = d('medicos').innerHTML;
            $('ptDet').classList.add('on'); $('ptDet').setAttribute('aria-hidden', 'false'); $('ptVelo').classList.add('on');
        }
        function cerrarDet() { $('ptDet').classList.remove('on'); $('ptDet').setAttribute('aria-hidden', 'true'); $('ptVelo').classList.remove('on'); }
        $('ptGrilla').addEventListener('click', e => { const t = e.target.closest('.pt-esp'); if (t) abrirDet(t); });
        [$('ptVelo'), $('ptCerrarDet'), $('ptVolverDet')].forEach(el => el.addEventListener('click', cerrarDet));

        document.addEventListener('keydown', e => {
            if (!exp.classList.contains('abierto')) return;
            const detalle = $('ptDet').classList.contains('on');
            if (e.key === 'Escape') { detalle ? cerrarDet() : cerrar(); }
            if (detalle || /INPUT|TEXTAREA/.test(document.activeElement.tagName)) return;
            if (e.key === 'ArrowRight') ir(paso + 1);
            if (e.key === 'ArrowLeft') ir(paso - 1);
        });

        // Buscador y filtros de especialidades (solo filtran lo que ya se muestra)
        let filtro = 'todas';
        function filtrar() {
            const q = $('ptBuscar').value.trim().toLowerCase();
            let visibles = 0;
            exp.querySelectorAll('.pt-esp').forEach(t => {
                const precio = parseFloat(t.dataset.precio) || 0, medicos = +t.dataset.medicos;
                const ok = t.dataset.buscar.includes(q) && (filtro === 'todas'
                    || (filtro === 'economica' && precio > 0 && precio <= 100) || (filtro === 'varios' && medicos > 1));
                t.style.display = ok ? '' : 'none';
                if (ok) visibles++;
            });
            $('ptVacio').style.display = visibles ? 'none' : 'block';
        }
        $('ptBuscar').addEventListener('input', filtrar);
        exp.querySelectorAll('.pt-chip').forEach(c => c.addEventListener('click', () => {
            exp.querySelectorAll('.pt-chip').forEach(x => x.classList.remove('activo'));
            c.classList.add('activo'); filtro = c.dataset.filtro; filtrar();
        }));
        ir(0);
    })();
    </script>
</body>
</html>