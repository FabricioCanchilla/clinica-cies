{{--
    Pantalla de precarga con el logo de la clínica.
    - Se ve al abrir la página y desaparece apenas termina de cargar.
    - Vuelve a aparecer cuando el usuario recarga, cambia de página, envía un formulario o hay una redirección.
    - No aparece en descargas (Excel, PDF en la misma pestaña), enlaces de correo/teléfono/WhatsApp
      ni en elementos con el atributo data-sin-carga. Por seguridad se oculta sola a los 12 segundos.
--}}
<style>
    #precarga {
        position: fixed; inset: 0; z-index: 99999; display: flex; flex-direction: column;
        align-items: center; justify-content: center; gap: 18px;
        background: rgba(248, 250, 249, .97); transition: opacity .25s ease, visibility .25s ease;
    }
    #precarga.oculta { opacity: 0; visibility: hidden; pointer-events: none; }
    #precarga img { width: 150px; max-width: 45vw; animation: precarga-latido 1.4s ease-in-out infinite; }
    #precarga .barra { width: 180px; height: 4px; border-radius: 4px; background: #e2e8f0; overflow: hidden; }
    #precarga .barra span {
        display: block; width: 40%; height: 100%; border-radius: 4px;
        background: linear-gradient(90deg, #3b6449, #cc783c); animation: precarga-avance 1.1s ease-in-out infinite;
    }
    #precarga p { margin: 0; color: #3b6449; font: 600 14px 'Segoe UI', Arial, sans-serif; letter-spacing: .3px; }
    @keyframes precarga-latido { 0%, 100% { transform: scale(1); opacity: 1; } 50% { transform: scale(.94); opacity: .8; } }
    @keyframes precarga-avance { 0% { transform: translateX(-110%); } 100% { transform: translateX(260%); } }
    @media (prefers-reduced-motion: reduce) { #precarga img, #precarga .barra span { animation: none; } }
</style>
<div id="precarga" role="status" aria-live="polite" aria-label="Cargando">
    <img src="{{ asset('images/logo-cies.png') }}" alt="Clínica CIES">
    <div class="barra"><span></span></div>
    <p>Cargando…</p>
</div>
<script>
(function () {
    const capa = document.getElementById('precarga');
    let sinCarga = false, reloj = null;

    function ocultar() { capa.classList.add('oculta'); clearTimeout(reloj); }
    function mostrar() {
        if (sinCarga) return;
        capa.classList.remove('oculta');
        clearTimeout(reloj);
        reloj = setTimeout(ocultar, 12000);
    }

    // Al terminar de cargar (y al volver con el botón «Atrás», que restaura la página desde caché)
    window.addEventListener('load', ocultar);
    window.addEventListener('pageshow', ocultar);
    if (document.readyState === 'complete') ocultar();

    // Descargas y enlaces externos no cambian de página: no se muestra la precarga
    function marcarSinCarga() { sinCarga = true; setTimeout(() => { sinCarga = false; }, 1500); }
    document.addEventListener('click', e => {
        const a = e.target.closest('a');
        if (!a) return;
        const href = a.getAttribute('href') || '';
        if (a.hasAttribute('download') || a.closest('[data-sin-carga]') || /^(mailto:|tel:|javascript:)/i.test(href)
            || /formato=xlsx|\/excel|\/descargar|wa\.me|whatsapp/i.test(href) || (a.target && a.target !== '_self')) {
            marcarSinCarga();
        }
    }, true);
    document.addEventListener('submit', e => {
        const f = e.target;
        const fmt = f.querySelector('[name=formato]');
        if (f.closest('[data-sin-carga]') || f.hasAttribute('data-sin-carga') || (f.target && f.target !== '_self')
            || (fmt && fmt.value === 'xlsx') || /\/excel/i.test(f.action || '')) {
            marcarSinCarga();
        }
    }, true);

    // Recargas, cambios de página, envío de formularios y redirecciones
    window.addEventListener('beforeunload', mostrar);
})();
</script>
