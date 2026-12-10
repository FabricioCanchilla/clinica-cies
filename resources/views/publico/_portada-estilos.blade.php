{{-- Estilos exclusivos de la portada (auth/login). Todas las clases llevan el prefijo "pt-"
     para no chocar con las del resto del portal público. Solo presentación: no cambia rutas ni datos. --}}
<style>
    :root {
        --pt-verde: #4C7D5F; --pt-verde-osc: #3B6449; --pt-verde-prof: #24402F; --pt-verde-txt: #2F5A40;
        --pt-verde-50: #F1F7F3; --pt-verde-100: #E1EEE5; --pt-verde-200: #C9DDD0;
        --pt-naranja: #CC783C; --pt-naranja-osc: #B4652E; --pt-naranja-50: #FBF3EC; --pt-naranja-100: #F5E2D2; --pt-naranja-txt: #8A4A1D;
        --pt-texto: #1F2A24; --pt-suave: #55625B; --pt-tenue: #8A948F; --pt-borde: #D3DDD6; --pt-linea: #D6E0D9; --pt-fondo: #E3EBE5;
        --pt-sombra: 0 1px 2px rgba(31,42,36,.04), 0 8px 24px -12px rgba(31,42,36,.18);
        --pt-sombra-alta: 0 2px 6px rgba(31,42,36,.05), 0 20px 44px -18px rgba(31,42,36,.30);
    }
    body.pt-portada { background: var(--pt-fondo); color: var(--pt-texto); -webkit-font-smoothing: antialiased; }

    /* ===== Botones de la portada ===== */
    .pt-btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 24px; border-radius: 10px;
        font: 700 15px 'Inter', system-ui, sans-serif; border: 2px solid transparent; cursor: pointer; text-decoration: none; white-space: nowrap;
        transition: transform .15s, box-shadow .2s, background .2s, border-color .2s, color .2s; }
    .pt-btn:hover { transform: translateY(-1px); }
    .pt-btn-verde { background: var(--pt-verde-osc); border-color: var(--pt-verde-prof); color: #fff; box-shadow: 0 6px 16px rgba(47,90,64,.38); }
    .pt-btn-verde:hover { background: var(--pt-verde-prof); color: #fff; }
    .pt-btn-naranja { background: var(--pt-naranja); border-color: var(--pt-naranja-osc); color: #fff; box-shadow: 0 6px 16px rgba(204,120,60,.30); }
    .pt-btn-naranja:hover { background: var(--pt-naranja-osc); color: #fff; }
    .pt-btn-claro { background: var(--pt-verde-50); color: var(--pt-verde-prof); border-color: var(--pt-verde); box-shadow: 0 4px 12px rgba(47,90,64,.14); }
    .pt-btn-claro:hover { background: var(--pt-verde-100); border-color: var(--pt-verde-osc); }
    .pt-btn-borde-naranja { background: var(--pt-naranja-50); color: var(--pt-naranja-txt); border-color: var(--pt-naranja); box-shadow: 0 4px 12px rgba(204,120,60,.14); }
    .pt-btn-borde-naranja:hover { background: var(--pt-naranja-100); }
    .pt-btn-sm { padding: 10px 16px; font-size: 14px; border-radius: 9px; }

    /* ===== Etiqueta ===== */
    .pt-etiqueta { display: inline-flex; align-items: center; gap: 8px; padding: 7px 14px; border-radius: 999px; background: var(--pt-verde-50);
        border: 1px solid var(--pt-verde-200); color: var(--pt-verde-txt); font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
    .pt-etiqueta.blanca { background: #fff; box-shadow: 0 4px 12px rgba(31,42,36,.12); }
    .pt-punto { width: 7px; height: 7px; border-radius: 50%; background: var(--pt-naranja); }

    /* ===== Hero ===== */
    .pt-hero { position: relative; min-height: 92vh; display: flex; align-items: center; padding: 150px 44px 170px; overflow: hidden;
        background: url("{{ asset('images/clinica-cies.png') }}") right center / cover no-repeat; }
    .pt-hero::before { content: ""; position: absolute; inset: 0;
        background: linear-gradient(90deg, #fff 0%, rgba(255,255,255,.97) 30%, rgba(255,255,255,.80) 48%, rgba(255,255,255,.15) 72%, rgba(255,255,255,0) 100%); }
    .pt-hero::after { content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 160px; background: linear-gradient(180deg, rgba(227,235,229,0), var(--pt-fondo)); }
    .pt-hero-txt { position: relative; z-index: 1; max-width: 660px; margin-left: clamp(0px, 8vw, 160px); }
    .pt-hero h1 { font-size: clamp(44px, 5.6vw, 76px); font-weight: 800; line-height: 1.02; letter-spacing: -.035em; margin: 22px 0; color: #13201A; }
    .pt-hero h1 span { color: var(--pt-verde); position: relative; z-index: 0; }
    .pt-hero h1 span::after { content: ""; position: absolute; left: 0; right: 0; bottom: 6px; height: 8px; background: var(--pt-naranja-100); z-index: -1; border-radius: 4px; }
    .pt-hero p { font-size: 19px; line-height: 1.7; color: #4E5B54; max-width: 600px; }
    .pt-hero-botones { display: flex; gap: 14px; flex-wrap: wrap; margin-top: 34px; }
    .pt-hero-botones .pt-btn { padding: 16px 26px; font-size: 16px; }

    /* ===== Compromisos ===== */
    .pt-compromisos { position: relative; z-index: 2; max-width: 1260px; margin: -120px auto 0; padding: 0 24px; width: 100%; }
    .pt-compromisos-in { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
    .pt-comp { display: flex; gap: 16px; align-items: flex-start; padding: 24px 22px; position: relative; background: #fff; border: 2px solid var(--pt-verde-200);
        border-radius: 14px; box-shadow: 0 14px 34px -18px rgba(31,42,36,.35); overflow: hidden; transition: transform .2s, box-shadow .2s; }
    .pt-comp::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 5px; background: var(--pt-verde); }
    .pt-comp:nth-child(even) { border-color: #EBCDB5; }
    .pt-comp:nth-child(even)::before { background: var(--pt-naranja); }
    .pt-comp:hover { transform: translateY(-2px); box-shadow: 0 18px 40px -18px rgba(47,90,64,.40); }
    .pt-comp-ico { flex-shrink: 0; width: 56px; height: 56px; border-radius: 15px; display: grid; place-items: center; font-size: 23px; background: var(--pt-verde-osc); color: #fff; }
    .pt-comp:nth-child(even) .pt-comp-ico { background: var(--pt-naranja); }
    .pt-comp h4 { font-size: 17px; font-weight: 800; margin-bottom: 5px; color: var(--pt-verde-prof); }
    .pt-comp:nth-child(even) h4 { color: var(--pt-naranja-txt); }
    .pt-comp p { font-size: 14px; line-height: 1.5; color: var(--pt-suave); font-weight: 500; }

    /* ===== Lanzador "Conoce CIES" ===== */
    .pt-lanzador { max-width: 1260px; margin: 80px auto 90px; padding: 0 24px; width: 100%; }
    .pt-lanz-cab { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; flex-wrap: wrap; padding-bottom: 26px; border-bottom: 1px solid var(--pt-linea); margin-bottom: 30px; }
    .pt-lanz-cab h2 { font-size: 36px; font-weight: 800; letter-spacing: -.02em; margin-top: 14px; color: var(--pt-texto); }
    .pt-lanz-cab h2 span { color: var(--pt-verde); }
    .pt-lanz-cab p { color: var(--pt-suave); font-size: 16px; margin-top: 8px; max-width: 560px; line-height: 1.6; }
    .pt-mosaico { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
    .pt-mos { position: relative; height: 250px; border-radius: 14px; overflow: hidden; cursor: pointer; border: 1px solid var(--pt-borde); box-shadow: var(--pt-sombra);
        transition: transform .25s, box-shadow .25s; background: #ddd center / cover no-repeat; text-decoration: none; display: block; }
    .pt-mos::before { content: ""; position: absolute; inset: 0; transition: .25s;
        background: linear-gradient(180deg, rgba(20,32,26,.40) 0%, rgba(20,32,26,0) 26%, rgba(20,32,26,0) 42%, rgba(20,32,26,.80) 100%); }
    .pt-mos:hover { transform: translateY(-3px); box-shadow: var(--pt-sombra-alta); }
    .pt-mos:hover::before { background: linear-gradient(180deg, rgba(36,64,47,.35) 0%, rgba(36,64,47,.15) 30%, rgba(36,64,47,.88) 100%); }
    .pt-mos-num { position: absolute; top: 16px; left: 16px; font-size: 12px; font-weight: 700; color: #fff; background: rgba(20,32,26,.35); border: 1px solid rgba(255,255,255,.45); padding: 5px 10px; border-radius: 999px; }
    .pt-mos-pie { position: absolute; left: 20px; right: 20px; bottom: 18px; color: #fff; display: flex; align-items: flex-end; justify-content: space-between; gap: 10px; }
    .pt-mos h3 { font-size: 19px; font-weight: 700; }
    .pt-mos small { display: block; font-size: 13px; opacity: .88; margin-top: 3px; }
    .pt-mos-flecha { flex-shrink: 0; width: 44px; height: 44px; border-radius: 50%; background: #fff; color: var(--pt-verde-prof); border: 2px solid var(--pt-verde); display: grid; place-items: center; transition: .2s; }
    .pt-mos:hover .pt-mos-flecha { background: var(--pt-naranja); border-color: var(--pt-naranja); color: #fff; }
    .pt-mos.mapa { background: linear-gradient(135deg, #E9F1EC, #F6F1EA); }
    .pt-mos.mapa::before { background: linear-gradient(180deg, rgba(255,255,255,0) 50%, rgba(255,255,255,.6) 100%); }
    .pt-mos-patron { position: absolute; inset: 0; opacity: .55; background-image: linear-gradient(var(--pt-verde-200) 1px, transparent 1px), linear-gradient(90deg, var(--pt-verde-200) 1px, transparent 1px); background-size: 28px 28px; }
    .pt-mos-pin { position: absolute; top: 38%; left: 50%; transform: translate(-50%, -50%); width: 58px; height: 58px; border-radius: 50%; background: #fff; color: var(--pt-naranja); display: grid; place-items: center; font-size: 24px; box-shadow: 0 0 0 10px rgba(204,120,60,.14), var(--pt-sombra-alta); }
    .pt-mos.mapa .pt-mos-num { color: var(--pt-verde-txt); background: #fff; border-color: var(--pt-verde-200); }
    .pt-mos.mapa .pt-mos-pie { color: var(--pt-texto); }
    .pt-mos.mapa small { color: var(--pt-suave); opacity: 1; }
    .pt-mos.mapa .pt-mos-flecha { background: var(--pt-verde-osc); color: #fff; }

    /* ===== Pantalla desplegable (explorador) ===== */
    .pt-exp { position: fixed; inset: 0; z-index: 180; background: #fff; transform: translateX(100%); visibility: hidden;
        transition: transform .55s cubic-bezier(.22,.8,.25,1), visibility 0s linear .55s; display: flex; flex-direction: column; }
    .pt-exp.abierto { transform: translateX(0); visibility: visible; transition: transform .55s cubic-bezier(.22,.8,.25,1), visibility 0s; }
    .pt-exp-barra { height: 74px; flex-shrink: 0; display: flex; align-items: center; gap: 22px; padding: 0 28px; background: rgba(255,255,255,.96); border-bottom: 1px solid var(--pt-linea); }
    .pt-exp-barra img { height: 42px; }
    .pt-pasos { flex: 1; display: flex; justify-content: center; gap: 6px; }
    .pt-paso { display: flex; align-items: center; gap: 10px; padding: 8px 16px 8px 8px; border-radius: 10px; border: 1px solid transparent; background: transparent;
        cursor: pointer; color: var(--pt-suave); font: 600 14px 'Inter', system-ui, sans-serif; transition: .2s; }
    .pt-paso-n { width: 28px; height: 28px; border-radius: 50%; display: grid; place-items: center; background: var(--pt-fondo); border: 1px solid var(--pt-borde); font-size: 12px; }
    .pt-paso:hover { background: var(--pt-fondo); }
    .pt-paso.activo { color: var(--pt-verde-txt); background: var(--pt-verde-50); border-color: var(--pt-verde-200); }
    .pt-paso.activo .pt-paso-n { background: var(--pt-verde); border-color: var(--pt-verde); color: #fff; }
    .pt-paso.hecho .pt-paso-n { background: var(--pt-verde-100); color: var(--pt-verde-txt); border-color: var(--pt-verde-200); }
    .pt-x { width: 42px; height: 42px; border-radius: 10px; border: 2px solid var(--pt-verde-200); background: #fff; color: var(--pt-verde-prof); cursor: pointer; font-size: 17px; transition: .15s; }
    .pt-x:hover { border-color: var(--pt-verde); }
    .pt-progreso { height: 3px; background: var(--pt-borde); flex-shrink: 0; }
    .pt-progreso div { height: 100%; width: 25%; background: linear-gradient(90deg, var(--pt-verde), var(--pt-naranja)); transition: width .5s; }
    .pt-escena { position: relative; flex: 1; min-height: 0; overflow: hidden; }
    .pt-pista { height: 100%; width: 100%; display: flex; transition: transform .6s cubic-bezier(.22,.8,.25,1); }
    .pt-lamina { flex: 0 0 100%; position: relative; overflow-y: auto; isolation: isolate; }
    .pt-fondo { position: sticky; top: 0; height: 0; z-index: -1; }
    .pt-fondo::before { content: ""; position: absolute; left: -16px; right: -16px; top: -16px; height: calc(100vh - 77px + 32px);
        background: var(--pt-img) center / cover no-repeat; filter: blur(2.5px) saturate(.85); }
    .pt-fondo::after { content: ""; position: absolute; left: 0; right: 0; top: 0; height: calc(100vh - 77px);
        background: radial-gradient(ellipse 70% 55% at 50% 28%, rgba(255,255,255,.55), rgba(255,255,255,0) 70%),
                    linear-gradient(180deg, rgba(244,249,246,.82) 0%, rgba(241,247,243,.68) 40%, rgba(241,247,243,.64) 65%, rgba(244,249,246,.80) 100%); }
    .pt-lam-in { max-width: 1200px; margin: 0 auto; padding: 48px 96px 120px; }
    .pt-lam-cab { text-align: center; max-width: 760px; margin: 0 auto 34px; }
    .pt-lam-cab h2 { font-size: 40px; font-weight: 800; letter-spacing: -.025em; margin: 16px 0 10px; color: var(--pt-texto);
        text-shadow: 0 0 18px rgba(255,255,255,.95), 0 0 4px rgba(255,255,255,.9); }
    .pt-lam-cab h2 span { color: var(--pt-verde); }
    .pt-lam-cab p { color: #2F3A34; font-size: 17px; line-height: 1.6; font-weight: 500; text-shadow: 0 0 14px #fff, 0 0 3px #fff; }
    .pt-lam-cab p strong { color: var(--pt-naranja-txt); }
    .pt-flecha { position: absolute; top: 50%; z-index: 4; transform: translateY(-50%); width: 60px; height: 60px; border-radius: 50%; cursor: pointer;
        display: grid; place-items: center; font-size: 20px; transition: .2s; }
    .pt-flecha.der { right: 24px; background: var(--pt-verde-osc); color: #fff; border: 2px solid var(--pt-verde-prof); box-shadow: 0 10px 26px rgba(76,125,95,.42); }
    .pt-flecha.der:hover { background: var(--pt-verde-prof); }
    .pt-flecha.izq { left: 24px; background: var(--pt-verde-50); color: var(--pt-verde-prof); border: 2px solid var(--pt-verde); box-shadow: var(--pt-sombra); }
    .pt-flecha[hidden] { display: none; }
    .pt-exp-pie { position: absolute; left: 0; right: 0; bottom: 0; z-index: 4; display: flex; justify-content: space-between; align-items: center; padding: 14px 28px;
        background: rgba(255,255,255,.95); border-top: 1px solid var(--pt-linea); }
    .pt-estado { font-size: 14px; color: var(--pt-suave); }
    .pt-estado b { color: var(--pt-texto); }
    .pt-exp-pie-acc { display: flex; gap: 10px; }

    /* Lámina 1: especialidades */
    .pt-herr { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; background: #fff; border: 1px solid var(--pt-borde);
        border-radius: 10px; padding: 10px 10px 10px 18px; box-shadow: 0 18px 40px -18px rgba(20,32,26,.45); margin-bottom: 24px; }
    .pt-buscar { display: flex; align-items: center; gap: 10px; flex: 1; min-width: 220px; color: var(--pt-tenue); }
    .pt-buscar input { border: 0; outline: 0; background: transparent; font: inherit; font-size: 15px; color: var(--pt-texto); width: 100%; padding: 9px 0; }
    .pt-chips { display: flex; gap: 6px; flex-wrap: wrap; }
    .pt-chip { border: 2px solid var(--pt-verde-200); background: #fff; color: var(--pt-verde-prof); font: 700 13px 'Inter', system-ui, sans-serif; padding: 9px 15px; border-radius: 10px; cursor: pointer; transition: .15s; }
    .pt-chip:hover { border-color: var(--pt-verde); }
    .pt-chip.activo { background: var(--pt-verde); border-color: var(--pt-verde); color: #fff; box-shadow: 0 4px 10px rgba(76,125,95,.28); }
    .pt-grilla { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 18px; }
    .pt-esp { position: relative; background: #fff; border: 1px solid var(--pt-verde-200); border-radius: 14px; padding: 22px 20px 18px;
        box-shadow: 0 18px 40px -18px rgba(20,32,26,.45); display: flex; flex-direction: column; gap: 16px; cursor: pointer; overflow: hidden;
        transition: transform .2s, box-shadow .2s, border-color .2s; text-align: left; font: inherit; color: inherit; }
    .pt-esp::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 4px; background: var(--pt-verde); }
    .pt-esp.c2 { border-color: #EBD3C0; } .pt-esp.c2::before { background: var(--pt-naranja); }
    .pt-esp.c3 { border-color: #D3DFD8; } .pt-esp.c3::before { background: linear-gradient(90deg, var(--pt-verde), var(--pt-naranja)); }
    .pt-esp:hover { transform: translateY(-2px); box-shadow: var(--pt-sombra-alta); }
    .pt-esp-sup { display: flex; gap: 14px; align-items: flex-start; }
    .pt-esp-ico { flex-shrink: 0; width: 48px; height: 48px; border-radius: 12px; display: grid; place-items: center; font-size: 19px; background: var(--pt-verde-50); color: var(--pt-verde); border: 1px solid var(--pt-verde-100); }
    .pt-esp.c2 .pt-esp-ico { background: var(--pt-naranja-50); color: var(--pt-naranja); border-color: var(--pt-naranja-100); }
    .pt-esp h3 { font-size: 16px; font-weight: 700; line-height: 1.3; color: var(--pt-texto); }
    .pt-esp-med { font-size: 13px; color: var(--pt-suave); margin-top: 4px; }
    .pt-esp-inf { display: flex; align-items: center; justify-content: space-between; padding-top: 14px; border-top: 1px dashed var(--pt-borde); margin-top: auto; }
    .pt-precio small { display: block; font-size: 11px; color: var(--pt-tenue); text-transform: uppercase; letter-spacing: .05em; font-weight: 600; }
    .pt-precio b { font-size: 20px; font-weight: 800; color: var(--pt-verde-txt); }
    .pt-precio b em { font-style: normal; font-size: 13px; color: var(--pt-suave); font-weight: 600; margin-right: 3px; }
    .pt-ver { display: inline-flex; align-items: center; gap: 7px; padding: 9px 14px; border-radius: 10px; background: var(--pt-verde-50); border: 2px solid var(--pt-verde);
        color: var(--pt-verde-prof); font-weight: 700; font-size: 13px; transition: .2s; }
    .pt-esp:hover .pt-ver { background: var(--pt-verde); border-color: var(--pt-verde); color: #fff; }
    .pt-vacio { grid-column: 1 / -1; display: none; text-align: center; padding: 40px; background: #fff; border: 1px dashed var(--pt-borde); border-radius: 14px; color: var(--pt-suave); }
    .pt-datos { display: none; }

    /* Panel de detalle */
    .pt-velo { position: absolute; inset: 0; background: rgba(20,32,26,.38); backdrop-filter: blur(2px); opacity: 0; pointer-events: none; transition: .3s; z-index: 8; }
    .pt-velo.on { opacity: 1; pointer-events: auto; }
    .pt-det { position: absolute; top: 0; right: 0; bottom: 0; width: min(440px, 100%); background: #fff; z-index: 9; display: flex; flex-direction: column;
        box-shadow: -20px 0 50px rgba(20,32,26,.2); transform: translateX(105%); transition: transform .4s cubic-bezier(.22,.8,.25,1); }
    .pt-det.on { transform: translateX(0); }
    .pt-det-cab { position: relative; padding: 28px; background: linear-gradient(135deg, var(--pt-verde-50), #fff 75%); border-bottom: 1px solid var(--pt-borde); }
    .pt-det-cab::after { content: ""; position: absolute; left: 28px; bottom: -1px; width: 60px; height: 3px; border-radius: 3px; background: var(--pt-naranja); }
    .pt-det-cab .pt-x { position: absolute; top: 18px; right: 18px; }
    .pt-det-ico { width: 58px; height: 58px; border-radius: 12px; background: #fff; border: 1px solid var(--pt-verde-200); color: var(--pt-verde); display: grid; place-items: center; font-size: 24px; }
    .pt-det-cab h3 { font-size: 23px; font-weight: 800; margin-top: 16px; color: var(--pt-texto); }
    .pt-det-cuerpo { flex: 1; overflow-y: auto; padding: 24px 28px; }
    .pt-tit { font-size: 12px; font-weight: 700; color: var(--pt-tenue); text-transform: uppercase; letter-spacing: .07em; margin-bottom: 12px; }
    .pt-costos { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 26px; }
    .pt-costo { border: 1px solid var(--pt-borde); border-radius: 12px; padding: 14px; }
    .pt-costo small { display: block; font-size: 12px; color: var(--pt-suave); margin-bottom: 4px; }
    .pt-costo b { font-size: 21px; font-weight: 800; color: var(--pt-texto); }
    .pt-costo.n { background: var(--pt-naranja-50); border-color: #EED6C3; } .pt-costo.n b { color: var(--pt-naranja-txt); }
    .pt-medico { display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid var(--pt-borde); border-radius: 12px; margin-bottom: 10px; }
    .pt-av { width: 42px; height: 42px; border-radius: 50%; display: grid; place-items: center; background: var(--pt-verde-100); color: var(--pt-verde-txt); font-weight: 700; font-size: 14px; flex-shrink: 0; }
    .pt-medico strong { display: block; font-size: 14px; color: var(--pt-texto); }
    .pt-medico span { font-size: 12px; color: var(--pt-suave); }
    .pt-det-pie { padding: 18px 28px; border-top: 1px solid var(--pt-borde); display: flex; }
    .pt-det-pie .pt-btn { flex: 1; }

    /* Lámina 2: quiénes somos */
    .pt-cifras { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
    .pt-cifra { background: #fff; border: 1px solid var(--pt-borde); border-radius: 14px; padding: 20px; text-align: center; box-shadow: 0 18px 40px -18px rgba(20,32,26,.45); border-bottom: 4px solid var(--pt-verde); }
    .pt-cifra:nth-child(even) { border-bottom-color: var(--pt-naranja); }
    .pt-cifra b { display: block; font-size: 34px; font-weight: 800; color: var(--pt-verde-txt); letter-spacing: -.02em; }
    .pt-cifra:nth-child(even) b { color: var(--pt-naranja-txt); }
    .pt-cifra span { font-size: 14px; color: var(--pt-suave); }
    .pt-dos { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .pt-info { background: #fff; border: 1px solid var(--pt-verde-200); border-radius: 16px; padding: 32px; box-shadow: 0 18px 40px -18px rgba(20,32,26,.45); position: relative; overflow: hidden; display: flex; flex-direction: column; }
    .pt-info::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background: var(--pt-verde); }
    .pt-info.n { border-color: #EBD3C0; } .pt-info.n::before { background: var(--pt-naranja); }
    .pt-info-ico { width: 52px; height: 52px; border-radius: 12px; display: grid; place-items: center; font-size: 21px; background: var(--pt-verde-50); color: var(--pt-verde); border: 1px solid var(--pt-verde-100); margin-bottom: 18px; }
    .pt-info.n .pt-info-ico { background: var(--pt-naranja-50); color: var(--pt-naranja); border-color: var(--pt-naranja-100); }
    .pt-info-tag { font-size: 12px; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; color: var(--pt-verde-txt); }
    .pt-info.n .pt-info-tag { color: var(--pt-naranja-txt); }
    .pt-info h3 { font-size: 23px; font-weight: 800; margin: 6px 0 12px; letter-spacing: -.01em; color: var(--pt-texto); }
    .pt-info p { color: var(--pt-suave); line-height: 1.7; font-size: 15.5px; margin-bottom: 24px; }
    .pt-info .pt-btn { align-self: flex-start; margin-top: auto; }

    /* Lámina 3: investigación */
    .pt-proyectos { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .pt-proy { background: #fff; border: 1px solid var(--pt-borde); border-radius: 16px; padding: 26px; box-shadow: 0 18px 40px -18px rgba(20,32,26,.45); display: flex; flex-direction: column; gap: 14px; border-top: 5px solid var(--pt-verde); }
    .pt-proy:nth-child(3n+2) { border-top-color: var(--pt-naranja); }
    .pt-proy:nth-child(3n) { border-top-color: var(--pt-verde-osc); }
    .pt-socio { align-self: flex-start; font-size: 11.5px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; padding: 6px 11px; border-radius: 6px; background: var(--pt-verde-50); color: var(--pt-verde-txt); border: 1px solid var(--pt-verde-100); }
    .pt-proy:nth-child(3n+2) .pt-socio { background: var(--pt-naranja-50); color: var(--pt-naranja-txt); border-color: var(--pt-naranja-100); }
    .pt-proy h3 { font-size: 18px; font-weight: 800; line-height: 1.35; color: var(--pt-texto); }
    .pt-dato { display: flex; gap: 10px; font-size: 14px; color: var(--pt-suave); line-height: 1.5; }
    .pt-dato i { width: 28px; height: 28px; flex-shrink: 0; border-radius: 8px; display: grid; place-items: center; background: var(--pt-fondo); color: var(--pt-naranja); font-size: 13px; }
    .pt-dato + .pt-dato i { color: var(--pt-verde); }
    .pt-centro { text-align: center; margin-top: 30px; }

    /* Lámina 4: ubicación */
    .pt-ubic { display: grid; grid-template-columns: 1.5fr 1fr; gap: 22px; }
    .pt-mapa { background: #fff; border: 1px solid var(--pt-verde-200); border-radius: 16px; padding: 10px; box-shadow: 0 18px 40px -18px rgba(20,32,26,.45); min-height: 440px; display: flex; }
    .pt-mapa iframe { flex: 1; border: 0; border-radius: 12px; min-height: 420px; background: var(--pt-verde-50); }
    .pt-contacto { background: #fff; border: 1px solid var(--pt-borde); border-radius: 16px; padding: 28px; box-shadow: 0 18px 40px -18px rgba(20,32,26,.45); display: flex; flex-direction: column; gap: 16px; border-top: 5px solid var(--pt-naranja); }
    .pt-contacto h3 { font-size: 21px; font-weight: 800; color: var(--pt-texto); }
    .pt-fila { display: flex; gap: 14px; align-items: flex-start; }
    .pt-fila-ico { width: 42px; height: 42px; flex-shrink: 0; border-radius: 12px; display: grid; place-items: center; background: var(--pt-verde-50); color: var(--pt-verde); border: 1px solid var(--pt-verde-100); }
    .pt-fila.r .pt-fila-ico { background: #FDECEC; color: #C24141; border-color: #F6D5D5; }
    .pt-fila small { display: block; font-size: 12px; color: var(--pt-tenue); font-weight: 600; text-transform: uppercase; letter-spacing: .05em; }
    .pt-fila b { font-size: 15px; color: var(--pt-texto); }
    .pt-contacto-btns { display: grid; gap: 10px; margin-top: auto; }

    body.pt-exp-abierto { overflow: hidden; }
    body.pt-exp-abierto .flotantes { opacity: 0; pointer-events: none; }

    @media (max-width: 980px) {
        .pt-hero { padding: 130px 20px 170px; }
        .pt-compromisos-in, .pt-mosaico, .pt-cifras { grid-template-columns: 1fr 1fr; }
        .pt-dos, .pt-proyectos, .pt-ubic { grid-template-columns: 1fr; }
        .pt-lam-in { padding: 32px 20px 120px; }
        .pt-flecha { top: auto; bottom: 86px; }
        .pt-paso-t { display: none; }
    }
    @media (max-width: 600px) {
        .pt-compromisos-in, .pt-mosaico, .pt-cifras { grid-template-columns: 1fr; }
        .pt-exp-pie .pt-btn { padding: 10px 12px; font-size: 13px; }
    }
</style>
