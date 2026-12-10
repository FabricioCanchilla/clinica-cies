<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') — Clínica CIES</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Paleta institucional tomada del logo CIES: verde #4C7D5F y naranja #CC783C */
        :root {
            --cies: #4c7d5f;
            --cies-dark: #3b6449;
            --cies-bg: #eef5f0;
            --cies-borde: #c9ddd0;
            --naranja: #cc783c;
            --naranja-dark: #b0622b;
            --naranja-bg: #fbf1e9;
            --bg: #e3ebe5;          /* fondo general verde suave (antes #f6f8f7): contrasta con las tarjetas blancas al proyectar */
            --panel: #ffffff;
            --borde: #d3ddd6;
            --borde-input: #cbd5e1;
            --titulo: #0f172a;
            --texto: #1e293b;
            --suave: #64748b;
            --tenue: #94a3b8;
            --foco: rgba(76,125,95,.18);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--texto);
            display: flex;
            min-height: 100vh;
        }
        a { color: var(--cies-dark); }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #dce5df; }
        ::-webkit-scrollbar-thumb { background: var(--borde-input); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--tenue); }

        /* ---------- Sidebar ---------- */
        aside {
            width: 256px;
            background: var(--panel);
            border-right: 1px solid var(--borde);
            box-shadow: 0 1px 2px rgba(0,0,0,.04);
            position: fixed;
            top: 0; bottom: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }
        .marca {
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            border-bottom: 3px solid var(--naranja);
            text-decoration: none;
        }
        .marca img { max-height: 54px; max-width: 100%; display: block; }
        nav { flex: 1; padding: 16px 0; overflow-y: auto; }
        nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 24px;
            border-left: 4px solid transparent;
            color: #475569;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: background .15s, color .15s;
        }
        nav a i { width: 18px; text-align: center; color: var(--tenue); }
        nav a:hover { background: var(--bg); color: var(--cies); }
        nav a:hover i { color: var(--cies); }
        nav a.activo {
            background: var(--cies-bg);
            color: var(--cies-dark);
            border-left-color: var(--naranja);
            font-weight: 600;
        }
        nav a.activo i { color: var(--cies); }
        .nav-titulo {
            padding: 22px 24px 8px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--tenue);
        }
        .pie-lateral {
            padding: 14px 24px;
            border-top: 1px solid var(--borde);
            font-size: 11px;
            color: var(--tenue);
            line-height: 1.5;
        }

        /* ---------- Contenido ---------- */
        .contenido { margin-left: 256px; flex: 1; min-width: 0; }
        header {
            height: 76px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 28px;
            background: var(--panel);
            border-bottom: 1px solid var(--borde);
            box-shadow: 0 1px 2px rgba(0,0,0,.04);
            position: sticky;
            top: 0;
            z-index: 5;
        }
        header .titulo { font-size: 18px; font-weight: 700; color: var(--texto); }
        header .titulo small { display: block; font-size: 12px; font-weight: 500; color: var(--suave); }
        header .quien { display: flex; align-items: center; gap: 18px; font-size: 14px; color: #475569; font-weight: 500; }
        header .quien i { color: var(--cies); margin-right: 4px; }
        header .campana { color: #475569; text-decoration: none; position: relative; font-size: 17px; }
        header .campana .cuenta {
            position: absolute; top: -8px; right: -12px;
            background: var(--naranja); color: #fff; border-radius: 999px;
            font-size: 10px; font-weight: 700; padding: 1px 6px;
        }
        header button {
            padding: 7px 16px;
            border-radius: 8px;
            border: 1px solid var(--borde-input);
            background: var(--panel);
            color: #334155;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(0,0,0,.05);
            transition: background .15s, border-color .15s, color .15s;
        }
        header button:hover { background: #fef2f2; border-color: #fca5a5; color: #b91c1c; }
        main { padding: 32px; max-width: 1400px; }
        h1 { font-size: 24px; font-weight: 700; color: var(--titulo); margin-bottom: 4px; }
        h2 { font-size: 17px; font-weight: 700; color: var(--titulo); margin-bottom: 14px; }
        h2 i, h3 i { color: var(--cies); margin-right: 6px; }
        .sub { color: var(--suave); margin-bottom: 24px; font-size: 14px; }

        /* ---------- Componentes ---------- */
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .card {
            background: var(--panel);
            border: 1px solid var(--borde);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 1px 2px rgba(0,0,0,.04);
        }
        .card .num { font-size: 34px; font-weight: 800; color: var(--cies); line-height: 1.1; }
        .card .lbl { color: var(--suave); font-size: 14px; margin-top: 4px; }
        .card-cabecera { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; }
        .card-cabecera h2 { margin-bottom: 0; }
        .tabla { overflow-x: auto; }

        /* Bienvenida y accesos rápidos */
        .bienvenida {
            display: flex; align-items: center; gap: 22px;
            background: linear-gradient(120deg, var(--cies-bg), #fff 70%);
            border: 1px solid var(--cies-borde);
            border-left: 6px solid var(--naranja);
            border-radius: 16px;
            padding: 24px 28px;
            margin-bottom: 26px;
        }
        .bienvenida img { height: 64px; }
        .bienvenida h1 { color: var(--cies-dark); }
        .bienvenida p { color: var(--suave); font-size: 14px; line-height: 1.6; }
        .accesos { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 28px; }
        a.acceso {
            display: flex; gap: 14px; align-items: flex-start;
            background: var(--panel); border: 1px solid var(--borde); border-radius: 16px;
            padding: 18px; text-decoration: none; color: inherit;
            box-shadow: 0 1px 2px rgba(0,0,0,.04);
            transition: transform .15s, box-shadow .15s, border-color .15s;
        }
        a.acceso:hover { transform: translateY(-3px); border-color: var(--cies-borde); box-shadow: 0 8px 20px rgba(15,23,42,.08); }
        .acceso .ico {
            flex-shrink: 0; width: 46px; height: 46px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            background: var(--cies-bg); color: var(--cies); font-size: 20px;
        }
        .acceso:nth-child(even) .ico { background: var(--naranja-bg); color: var(--naranja); }
        .acceso strong { display: block; color: var(--titulo); font-size: 15px; margin-bottom: 3px; }
        .acceso span { color: var(--suave); font-size: 13px; line-height: 1.5; }
        .acceso .cifra { display: inline-block; margin-top: 6px; font-weight: 700; color: var(--cies-dark); font-size: 13px; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th {
            text-align: left;
            padding: 12px;
            background: var(--bg);
            border-bottom: 1px solid var(--borde);
            color: var(--suave);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
        }
        td { padding: 12px; border-bottom: 1px solid var(--borde); color: var(--texto); }
        td small { color: var(--suave); }
        tbody tr:hover td { background: #f8faf9; }
        tr:last-child td { border-bottom: 0; }
        .derecha { text-align: right; }
        .nowrap { white-space: nowrap; }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .03em;
            background: #f1f5f9;
            color: #475569;
            white-space: nowrap;
        }
        .badge.activo { background: #dcebe1; color: #2d4c39; }
        .badge.bloqueado, .badge.inactivo, .badge.critica { background: #fee2e2; color: #b91c1c; }
        .badge.media { background: #fef3c7; color: #b45309; }
        .badge.alta { background: #ffedd5; color: #c2410c; }
        .badge.baja { background: #dbeafe; color: #1d4ed8; }
        /* RNF011: estados de cita (mismos colores en todos los módulos) */
        .estado-confirmada        { background: #dcebe1; color: #2d4c39; border-color: var(--cies); }
        .estado-pendiente-de-pago { background: #fef3c7; color: #92400e; border-color: #f59e0b; }
        .estado-atendida          { background: #dbeafe; color: #1d4ed8; border-color: #3b82f6; }
        .estado-cancelada         { background: #fee2e2; color: #b91c1c; border-color: #ef4444; }
        .estado-expirada          { background: #f1f5f9; color: #64748b; border-color: #94a3b8; }
        .estado-no-asistio        { background: #fce7f3; color: #9d174d; border-color: #ec4899; }
        .estado-en-espera         { background: #ede9fe; color: #5b21b6; border-color: #8b5cf6; }
        .estado-en-consulta       { background: #ccfbf1; color: #115e59; border-color: #14b8a6; }
        /* RN06: aviso de cierre por inactividad */
        #aviso-inactividad { position: fixed; right: 20px; bottom: 20px; z-index: 50; max-width: 340px; background: #fff;
            border: 1px solid #fde68a; border-left: 5px solid var(--naranja); border-radius: 12px; padding: 14px 16px;
            box-shadow: 0 10px 30px rgba(15,23,42,.18); font-size: 14px; display: none; }

        .barra { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
        .barra input, .barra select {
            padding: 9px 12px;
            background: var(--panel);
            border: 1px solid var(--borde-input);
            border-radius: 8px;
            color: var(--texto);
            font-family: inherit;
            font-size: 14px;
        }
        .barra input { flex: 1; max-width: 340px; }
        .barra input:focus, .barra select:focus { outline: none; border-color: var(--cies); box-shadow: 0 0 0 3px var(--foco); }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 8px;
            border: 1px solid var(--borde-input);
            background: var(--panel);
            color: #334155;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: 0 1px 2px rgba(0,0,0,.05);
            transition: background .15s, border-color .15s, color .15s;
        }
        .btn:hover { background: var(--bg); border-color: var(--cies); color: var(--cies-dark); }
        .btn.sm { padding: 4px 10px; font-size: 12px; }
        .btn.peligro { color: #b91c1c; }
        .btn.peligro:hover { border-color: #fca5a5; color: #dc2626; background: #fef2f2; }
        .btn.aviso { background: #fffbeb; border-color: #fde68a; color: #92400e; }
        .btn.principal {
            background: var(--cies);
            border-color: var(--cies);
            color: #fff;
            box-shadow: 0 2px 6px rgba(76,125,95,.3);
        }
        .btn.principal:hover { background: var(--cies-dark); border-color: var(--cies-dark); color: #fff; }
        .btn.acento {
            background: var(--naranja);
            border-color: var(--naranja);
            color: #fff;
            box-shadow: 0 2px 6px rgba(204,120,60,.3);
        }
        .btn.acento:hover { background: var(--naranja-dark); border-color: var(--naranja-dark); color: #fff; }
        .btn.bloque { width: 100%; justify-content: center; padding: 12px; font-size: 15px; }
        .acciones { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }
        .acciones form { display: inline; }

        .alerta { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border: 1px solid transparent; }
        .alerta.ok { background: var(--cies-bg); border-color: var(--cies-borde); color: #2d4c39; }
        .alerta.error { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
        .alerta.aviso { background: #fffbeb; border-color: #fde68a; color: #92400e; }
        .alerta.info { background: var(--naranja-bg); border-color: #f1d3bd; color: #7a4219; }
        .ayuda { font-size: 12px; color: var(--suave); margin-top: -10px; margin-bottom: 16px; }
        .vacio { text-align: center; color: var(--suave); padding: 26px 10px; font-size: 14px; }
        .vacio i { display: block; font-size: 28px; color: var(--cies-borde); margin-bottom: 8px; }

        .formulario { max-width: 520px; }
        .formulario.ancho { max-width: 760px; }
        .formulario label { display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px; }
        .formulario input, .formulario select, .formulario textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 16px;
            background: var(--bg);
            border: 1px solid var(--borde-input);
            border-radius: 8px;
            color: var(--titulo);
            font-family: inherit;
            font-size: 14px;
        }
        .formulario textarea { resize: vertical; }
        .formulario input:focus, .formulario select:focus, .formulario textarea:focus {
            outline: none;
            border-color: var(--cies);
            background: #fff;
            box-shadow: 0 0 0 3px var(--foco);
        }
        .formulario input:disabled, .formulario select:disabled { opacity: .6; cursor: not-allowed; }
        .fila { display: grid; grid-template-columns: 1fr 1fr; gap: 0 16px; }

        /* Resumen clave–valor (detalle de cita, pago) */
        .resumen { border: 1px solid var(--borde); border-radius: 12px; overflow: hidden; margin-bottom: 20px; }
        .resumen div { display: flex; justify-content: space-between; gap: 16px; padding: 11px 16px; border-bottom: 1px solid var(--borde); font-size: 14px; }
        .resumen div:last-child { border-bottom: 0; }
        .resumen span:first-child { color: var(--suave); }
        .resumen span:last-child { font-weight: 600; text-align: right; }
        .resumen .total { background: var(--cies-bg); color: var(--cies-dark); font-size: 17px; }

        @media (max-width: 800px) {
            body { flex-direction: column; }
            aside { position: static; width: 100%; flex-direction: row; overflow-x: auto; border-right: 0; border-bottom: 1px solid var(--borde); }
            .marca { height: auto; border-bottom: 0; padding: 8px 12px; }
            .marca img { max-height: 36px; }
            .nav-titulo, .pie-lateral { display: none; }
            nav { display: flex; padding: 0; overflow: visible; }
            nav a { border-left: 0; border-bottom: 3px solid transparent; white-space: nowrap; padding: 14px 16px; }
            nav a.activo { border-bottom-color: var(--naranja); }
            .contenido { margin-left: 0; }
            header { padding: 0 16px; height: 64px; }
            header .quien .usuario { display: none; }
            main { padding: 20px 16px; }
            .fila { grid-template-columns: 1fr; }
            .bienvenida { flex-direction: column; text-align: center; }
        }
    </style>
    <style>
        /* ===== Acabado visual profesional (solo estilos; se apoya en las mismas clases de siempre) ===== */
        :root { --cies-prof: #24402F; --bg: #e3ebe5; --borde: #d3ddd6; --borde-input: #cfd9d3; --titulo: #16231c; --texto: #1f2a24; --suave: #5f6b65; --tenue: #8a948f;
                --sombra: 0 1px 2px rgba(31,42,36,.04), 0 4px 14px -8px rgba(31,42,36,.14); }
        body { font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif; -webkit-font-smoothing: antialiased; }
        aside { width: 264px; box-shadow: none; }
        .marca { height: 80px; }
        nav { padding: 14px 0; }
        nav a { position: relative; margin: 2px 12px; padding: 10px 14px; border-left: 0; border-radius: 10px; color: #3e4a44; }
        nav a:hover { background: #f3f7f4; color: var(--cies-dark); }
        nav a.activo { background: var(--cies-bg); color: var(--cies-prof); font-weight: 700; }
        nav a.activo::before { content: ""; position: absolute; left: -12px; top: 8px; bottom: 8px; width: 4px; border-radius: 0 4px 4px 0; background: var(--naranja); }
        .nav-titulo { padding: 20px 26px 6px; font-size: 11.5px; letter-spacing: .1em; }
        .contenido { margin-left: 264px; }
        header { height: 80px; padding: 0 30px; background: rgba(255,255,255,.96); backdrop-filter: blur(8px); box-shadow: none; }
        header .titulo { font-size: 19px; font-weight: 800; color: var(--titulo); letter-spacing: -.01em; }
        header .titulo small { font-size: 12.5px; letter-spacing: 0; }
        header .campana { width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; color: #55625B; }
        header .campana:hover { background: #f3f7f4; }
        header .campana .cuenta { top: -2px; right: -2px; font-size: 10.5px; font-weight: 800; padding: 2px 6px; border: 2px solid #fff; }
        header .usuario { display: flex; align-items: center; gap: 10px; }
        header .usuario .av { width: 38px; height: 38px; border-radius: 50%; background: var(--cies); color: #fff; display: grid; place-items: center; font-size: 15px; }
        header .usuario .av i { color: #fff; margin: 0; }
        header .usuario b { display: block; font-size: 14px; color: var(--titulo); line-height: 1.2; }
        header .usuario small { font-size: 12px; color: var(--suave); }
        header button { display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border-radius: 10px; border: 2px solid var(--cies-borde); color: var(--cies-prof); font-size: 13px; font-weight: 700; box-shadow: none; }
        header button:hover { background: #fef2f2; border-color: #f3a5a5; color: #b91c1c; }
        h1 { font-size: 26px; font-weight: 800; color: var(--titulo); letter-spacing: -.02em; }
        h2 { font-size: 17px; }
        h2 i, h3 i { margin-right: 8px; }
        .card { border-color: #e6ece8; border-radius: 16px; padding: 22px; box-shadow: var(--sombra); }

        /* Tablas */
        table { border-collapse: separate; border-spacing: 0; }
        th { padding: 12px 14px; background: #eef5f0; color: var(--cies-prof); font-size: 11.5px; font-weight: 800; letter-spacing: .06em; border-bottom: 2px solid var(--cies-borde); }
        thead tr:first-child th:first-child { border-top-left-radius: 10px; }
        thead tr:first-child th:last-child { border-top-right-radius: 10px; }
        td { padding: 13px 14px; border-bottom: 1px solid #edf1ee; }
        tbody tr:hover td { background: #f7fbf8; }

        /* Etiquetas */
        .badge { padding: 4px 11px; font-size: 11.5px; letter-spacing: .02em; }
        .badge.activo { background: #e3f1e8; color: #25603d; }
        .badge.bloqueado, .badge.inactivo { background: #fde8e8; color: #b42323; }

        /* Botones con más presencia (se ven bien también en proyector) */
        .btn { gap: 7px; padding: 9px 16px; border-radius: 10px; border: 2px solid var(--cies-borde); color: var(--cies-prof); font-size: 13.5px; font-weight: 700; box-shadow: none; }
        .btn:hover { background: var(--cies-bg); border-color: var(--cies); color: var(--cies-prof); }
        .btn.sm { padding: 6px 12px; font-size: 12.5px; border-radius: 9px; }
        .btn.principal { background: var(--cies-dark); border-color: var(--cies-prof); color: #fff; box-shadow: 0 2px 8px rgba(47,90,64,.22); }
        .btn.principal:hover { background: var(--cies-prof); border-color: var(--cies-prof); color: #fff; }
        .btn.acento { border-color: var(--naranja-dark); box-shadow: 0 2px 8px rgba(204,120,60,.25); }
        .btn.peligro { color: #b42323; border-color: #f3c4c4; }
        .btn.peligro:hover { background: #fef2f2; border-color: #e57373; color: #b42323; }
        .btn.aviso { border-color: #f1d58a; }

        /* Personas y etiquetas de color (iniciales con CSS: no cambian el texto de la tabla) */
        .persona { display: flex; align-items: center; gap: 12px; }
        .persona::before { content: attr(data-ini); flex-shrink: 0; width: 34px; height: 34px; border-radius: 50%; display: grid; place-items: center; font-weight: 800; font-size: 12px;
                           color: var(--c, #3b6449); background: var(--cb, #e3efe7); }
        .persona strong { font-weight: 600; color: var(--titulo); }
        .etq { display: inline-flex; align-items: center; gap: 7px; padding: 4px 10px; border-radius: 999px; font-size: 12.5px; font-weight: 600; color: var(--c, #2f5a40); background: var(--cb, #e3efe7); }
        .etq::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
        .fecha { display: inline-flex; align-items: center; gap: 7px; }
        .fecha i { color: var(--naranja); }

        @media (max-width: 800px) {
            aside { width: 100%; }
            nav a { margin: 0; border-radius: 0; }
            nav a.activo::before { display: none; }
            .contenido { margin-left: 0; }
        }
    </style>
    <style>
        /* ===== Listados y formularios (solo presentación) ===== */
        .encabezado-pagina { position: relative; display: flex; align-items: center; gap: 20px; flex-wrap: wrap; padding: 24px 26px; margin-bottom: 20px;
            border-radius: 18px; border: 1px solid var(--cies-borde); overflow: hidden; box-shadow: var(--sombra);
            background: radial-gradient(circle at 92% 20%, rgba(204,120,60,.10), transparent 32%), linear-gradient(115deg, #eaf3ed 0%, #f6faf7 55%, #fff 100%); }
        .encabezado-pagina::after { content: ""; position: absolute; right: -40px; bottom: -60px; width: 220px; height: 220px; border-radius: 50%; border: 28px solid rgba(76,125,95,.06); pointer-events: none; }
        .encabezado-pagina.naranja { border-color: #f1d9c5; background: radial-gradient(circle at 92% 20%, rgba(76,125,95,.10), transparent 32%), linear-gradient(115deg, #fbf1e8 0%, #fdf8f3 55%, #fff 100%); }
        .encabezado-pagina.naranja::after { border-color: rgba(204,120,60,.07); }
        .enc-ico { width: 56px; height: 56px; border-radius: 16px; display: grid; place-items: center; font-size: 23px; color: #fff; flex-shrink: 0;
                   background: linear-gradient(135deg, #5b8f6e, #3b6449); box-shadow: 0 8px 18px -6px rgba(47,90,64,.55); }
        .encabezado-pagina.naranja .enc-ico { background: linear-gradient(135deg, #de8c50, #b9662b); box-shadow: 0 8px 18px -6px rgba(185,102,43,.55); }
        .enc-txt { flex: 1; }
        .encabezado-pagina h1 { color: var(--cies-prof); margin-bottom: 4px; }
        .encabezado-pagina .sub { margin: 0; }
        .encabezado-pagina .btn { position: relative; z-index: 1; }

        .barra.buscador { align-items: center; background: #fff; border: 1px solid var(--borde); border-left: 4px solid var(--cies); border-radius: 14px; padding: 12px; box-shadow: var(--sombra); }
        .barra .campo-buscar { position: relative; flex: 1; max-width: 460px; }
        .barra .campo-buscar i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--tenue); font-size: 14px; }
        .barra .campo-buscar input { width: 100%; max-width: none; padding-left: 38px; }
        .barra.buscador input, .barra.buscador select { padding: 10px 12px; border: 1.5px solid var(--borde-input); border-radius: 10px; }
        .barra.buscador .campo-buscar input { padding-left: 38px; }
        .barra .btn { padding: 10px 18px; }
        .barra .btn.buscar { background: var(--cies-dark); border-color: var(--cies-prof); color: #fff; }
        .barra .btn.buscar:hover { background: var(--cies-prof); color: #fff; }

        .card.lista-card { position: relative; overflow: hidden; padding: 18px 20px; }
        .card.lista-card::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 3px; background: linear-gradient(90deg, var(--cies), #7fae8f 60%, var(--naranja)); }
        .lista-card .tabla-herr label { color: var(--cies-dark); }
        .lista-card th { background: linear-gradient(180deg, #e9f3ec, #e2eee6); }
        .lista-card tbody tr:nth-child(even) td { background: #fafcfb; }
        .lista-card tbody tr:hover td { background: #f1f8f3; }
        .lista-card tbody tr:hover td:first-child { box-shadow: inset 3px 0 0 var(--naranja); }
        .lista-card .persona strong, .lista-card .codigo, .lista-card td.nowrap { white-space: nowrap; }
        .persona::before { box-shadow: 0 0 0 2px #fff, 0 0 0 3px var(--cb, #e3efe7); }
        .persona .datos div { color: var(--suave); font-size: 12px; margin-top: 2px; }
        .etq { border: 1px solid color-mix(in srgb, var(--c, #2f5a40) 22%, transparent); }
        .badge.activo { background: #dff0e5; color: #1f5a36; border: 1px solid #bfdfca; }
        .badge.bloqueado { background: #fde3e3; color: #a61e1e; border: 1px solid #f4c2c2; }
        .badge.media { background: #fbf3e0; color: #7a5a12; }
        .codigo { display: inline-block; font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', monospace; font-size: 12.5px; font-weight: 600; color: var(--cies-prof);
                  background: #eef5f0; border: 1px solid #d6e6dc; padding: 3px 8px; border-radius: 7px; letter-spacing: .02em; }
        .usuario-chip { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: #34507a; background: #eef3fa; border: 1px solid #d3deef; padding: 3px 9px; border-radius: 7px; }
        .usuario-chip::before { content: "\f007"; font-family: 'Font Awesome 6 Free'; font-weight: 900; font-size: 10px; opacity: .7; }
        .con-icono { display: inline-flex; align-items: center; gap: 8px; white-space: nowrap; }
        .con-icono i { width: 24px; height: 24px; border-radius: 7px; display: grid; place-items: center; font-size: 11px; background: #e8f2ec; color: var(--cies-dark); }
        .con-icono.naranja i { background: #fbeadc; color: var(--naranja-dark); }
        .con-icono.azul i { background: #e6edf7; color: #34507a; }
        .con-icono.tenue { color: var(--tenue); } .con-icono.tenue i { background: #f5f6f6; color: var(--tenue); }
        .sexo { display: inline-grid; place-items: center; width: 28px; height: 28px; border-radius: 8px; font-weight: 800; font-size: 12.5px; background: #f3f6f4; color: var(--suave); }
        .sexo.f { background: #f9e3d2; color: #8a4a1d; border: 1px solid #f0cfb3; } .sexo.m { background: #dbece1; color: #2f5a40; border: 1px solid #c3dccb; }
        .intentos { display: inline-grid; place-items: center; min-width: 28px; height: 26px; padding: 0 8px; border-radius: 8px; font-weight: 700; font-size: 13px; background: #f3f6f4; color: var(--suave); }
        .intentos.alerta { background: #fdf0e6; color: #a4561f; } .intentos.critico { background: #fde8e8; color: #b42323; }
        .acciones-fila { display: flex; gap: 6px; align-items: center; flex-wrap: nowrap; }
        .acciones-fila form { display: inline; }
        .acciones-fila .btn { padding: 6px 11px; font-size: 12.5px; border-radius: 9px; gap: 6px; }
        .btn.editar { border-color: var(--cies); color: var(--cies-prof); background: var(--cies-bg); }
        .btn.editar:hover { background: var(--cies-dark); border-color: var(--cies-prof); color: #fff; }
        .btn.clave { color: #7a5a12; border-color: #efd9a6; background: #fff; }
        .btn.clave:hover { background: #fbf3e0; border-color: #d9b46a; color: #7a5a12; }
        .tu-cuenta { font-size: 12px; font-weight: 600; color: var(--suave); background: #f3f6f4; padding: 5px 10px; border-radius: 8px; white-space: nowrap; }

        /* Formularios por secciones */
        .formulario input, .formulario select, .formulario textarea { padding: 11px 13px; margin-bottom: 18px; background: #fff; border: 1.5px solid var(--borde-input); border-radius: 10px; font-size: 14.5px; transition: border-color .15s, box-shadow .15s; }
        .formulario input:hover, .formulario select:hover { border-color: #b8c8be; }
        .formulario input:focus, .formulario select:focus, .formulario textarea:focus { box-shadow: 0 0 0 4px var(--foco); }
        .formulario input[type=date] { color-scheme: light !important; }
        .formulario label { font-size: 12.5px; font-weight: 700; color: #3e4a44; margin-bottom: 6px; }
        .formulario label .obl { color: #c0392b; margin-left: 3px; }
        .fila { gap: 0 18px; }
        .formulario.con-secciones { max-width: 900px; padding: 0; position: relative; overflow: hidden; }
        .formulario.con-secciones::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 3px; background: linear-gradient(90deg, var(--cies), #7fae8f 60%, var(--naranja)); }
        .seccion-form { padding: 22px 26px 8px; border-bottom: 1px solid #eef2ef; }
        .seccion-tit { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; }
        .seccion-tit .n { width: 30px; height: 30px; border-radius: 50%; display: grid; place-items: center; font-weight: 800; font-size: 13px; background: var(--cies-bg); color: var(--cies-dark); border: 1.5px solid var(--cies-borde); }
        .seccion-form:nth-of-type(even) .seccion-tit .n { background: var(--naranja-bg); color: var(--naranja-dark); border-color: #f1d3bd; }
        .seccion-tit b { font-size: 15.5px; color: var(--titulo); }
        .seccion-tit small { display: block; font-size: 12.5px; color: var(--suave); font-weight: 400; margin-top: 1px; }
        #bloque-medico { background: #f6faf7; border: 1px dashed var(--cies-borde); border-radius: 12px; padding: 16px 16px 0; margin-bottom: 18px; }
        .form-pie { display: flex; gap: 10px; align-items: center; padding: 18px 26px; background: #f8fbf9; }
        .form-pie .btn { padding: 11px 20px; font-size: 14px; }

        /* Aviso de campos obligatorios (el navegador sigue bloqueando el envío igual que antes; solo cambia cómo se muestra) */
        .aviso-faltan { display: none; align-items: center; gap: 12px; margin: 18px 26px 0; padding: 12px 16px; border-radius: 12px; background: #fdf0f0; border: 1px solid #f3c6c6; color: #8f1f1f; font-size: 14px; }
        .aviso-faltan i { font-size: 18px; color: #c0392b; }
        .aviso-faltan.on { display: flex; }
        .formulario .campo-error { border-color: #e08a8a; background-color: #fffafa; box-shadow: 0 0 0 4px rgba(214,69,69,.10); }
        .msg-error { display: flex; align-items: center; gap: 6px; margin: -12px 0 16px; font-size: 12.5px; font-weight: 600; color: #b42323; }
        .formulario .campo-ok { border-color: #9fcbae; }

        .vacio-estado { max-width: 640px; text-align: center; background: #fff; border: 1px solid var(--borde); border-radius: 18px; padding: 40px 32px; box-shadow: var(--sombra); position: relative; overflow: hidden; }
        .vacio-estado::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 3px; background: linear-gradient(90deg, var(--cies), var(--naranja)); }
        .vacio-ico { width: 86px; height: 86px; margin: 0 auto 18px; border-radius: 50%; display: grid; place-items: center; font-size: 34px; color: var(--naranja-dark); background: radial-gradient(circle, #fff 55%, var(--naranja-bg) 56%); border: 2px dashed #ecc5a6; }
        .vacio-estado h2 { font-size: 20px; margin-bottom: 8px; }
        .vacio-estado p { color: var(--suave); font-size: 14.5px; line-height: 1.6; margin-bottom: 22px; }
        .vacio-estado .acc { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
        @media (max-width: 800px) { .seccion-form, .form-pie { padding-left: 16px; padding-right: 16px; } }
    </style>
    <style>
        /* ===== Supervisión: Citas, Caja, Internación (solo presentación) ===== */
        .filtro-supervision { flex-wrap: wrap; gap: 12px; align-items: flex-end; margin-bottom: 20px; }
        .filtro-supervision .campo { display: flex; flex-direction: column; gap: 5px; margin: 0; }
        .filtro-supervision .campo span { font-size: 11px; font-weight: 700; color: var(--cies-dark); text-transform: uppercase; letter-spacing: .05em; }
        .filtro-supervision .campo.ancho { flex: 1; min-width: 220px; }
        .filtro-supervision .campo.ancho select { width: 100%; }

        .estados { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 22px; }
        .estado-tarjeta { display: flex; align-items: center; gap: 14px; background: #fff; border: 1px solid var(--borde); border-radius: 14px; padding: 16px 18px; box-shadow: var(--sombra); position: relative; overflow: hidden; }
        .estado-tarjeta::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: var(--c); }
        .estado-tarjeta .ico { width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; font-size: 17px; color: var(--c); background: var(--cb); flex-shrink: 0; }
        .estado-tarjeta .num { font-size: 26px; font-weight: 800; color: var(--titulo); line-height: 1.1; letter-spacing: -.02em; }
        .estado-tarjeta .lbl { font-size: 13px; color: var(--suave); margin-top: 2px; }
        .estado-tarjeta.cero { opacity: .62; } .estado-tarjeta.cero .num { color: var(--tenue); }

        .camas-resumen { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
        .cama-tarjeta { background: #fff; border: 1px solid var(--borde); border-radius: 16px; padding: 20px; box-shadow: var(--sombra); position: relative; overflow: hidden; }
        .cama-tarjeta::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 4px; background: var(--c); }
        .cama-tarjeta .fila-sup { display: flex; align-items: center; justify-content: space-between; }
        .cama-tarjeta .num { font-size: 34px; font-weight: 800; color: var(--c); line-height: 1; }
        .cama-tarjeta .ico { width: 46px; height: 46px; border-radius: 13px; display: grid; place-items: center; font-size: 19px; color: var(--c); background: var(--cb); }
        .cama-tarjeta .lbl { font-size: 14px; color: var(--suave); margin: 8px 0 12px; }
        .cama-tarjeta .barra-cama { height: 7px; border-radius: 99px; background: #eef2ef; overflow: hidden; }
        .cama-tarjeta .barra-cama span { display: block; height: 100%; border-radius: 99px; background: var(--c); }
        .cama-tarjeta small { display: block; margin-top: 6px; font-size: 12px; color: var(--tenue); }

        h2.seccion { display: flex; align-items: center; gap: 10px; font-size: 18px; margin: 6px 0 12px; }
        h2.seccion i { width: 32px; height: 32px; border-radius: 10px; display: grid; place-items: center; background: var(--cies-bg); color: var(--cies-dark); font-size: 14px; margin: 0; }
        h2.seccion.naranja i { background: var(--naranja-bg); color: var(--naranja-dark); }
        h2.seccion .cuenta { font-size: 12px; font-weight: 700; color: var(--suave); background: #fff; border: 1px solid var(--borde); padding: 3px 9px; border-radius: 999px; }

        .lista-card .persona .datos small { display: block; margin-top: 2px; }
        .monto { font-weight: 700; color: var(--titulo); white-space: nowrap; }
        th.derecha, td.derecha { text-align: right; }
        .dif { display: inline-flex; align-items: center; gap: 6px; font-weight: 800; padding: 4px 10px; border-radius: 8px; white-space: nowrap; }
        .dif.ok { background: #e3f1e8; color: #25603d; } .dif.mal { background: #fde8e8; color: #b42323; }
        .nro-cama { display: inline-grid; place-items: center; width: 34px; height: 34px; border-radius: 10px; font-weight: 800; background: #f3f7f4; border: 1px solid var(--borde); color: var(--cies-prof); }
        .sala strong { display: block; color: var(--titulo); font-weight: 600; }
        .sala small { display: flex; align-items: center; gap: 5px; margin-top: 2px; }
        .sala small i { color: var(--naranja); }
        .anulados { display: inline-flex; align-items: center; gap: 5px; margin-top: 3px; font-size: 12px; font-weight: 600; color: #b42323; white-space: nowrap; }
        .tabla-compacta th, .tabla-compacta td { padding-left: 10px; padding-right: 10px; }
        .tabla-compacta th { white-space: normal; }

        /* Estados con el mismo tono en todo el sistema */
        .badge.estado-confirmada, .badge.estado-abierta, .badge.estado-emitido, .badge.estado-disponible, .badge.estado-completada { background: #e3f1e8; color: #25603d; border: 1px solid #c3dfcc; }
        .badge.estado-atendida, .badge.estado-internado { background: #e1efeb; color: #1f5f52; border: 1px solid #bddbd2; }
        .badge.estado-pendiente-de-pago, .badge.estado-limpieza, .lista-card .badge.media { background: #fbf3e0; color: #7a5a12; border: 1px solid #efd9a6; }
        .badge.estado-cancelada, .badge.estado-anulado, .badge.estado-ocupada, .lista-card .badge.critica { background: #fde8e8; color: #b42323; border: 1px solid #f4c2c2; }
        .badge.estado-expirada, .badge.estado-cerrada, .badge.estado-alta { background: #eef1f0; color: #4a5751; border: 1px solid #dfe4e1; }
        .badge.estado-no-asistio { background: #f6e6dc; color: #7f3f1a; border: 1px solid #ebc9b3; }
        .badge.estado-en-espera { background: #fbeee3; color: #8a4a1d; border: 1px solid #f0d3bb; }
        .badge.estado-en-consulta { background: #eef4e6; color: #4b6a2c; border: 1px solid #d5e3c4; }
        .lista-card .badge::before { content: ""; display: inline-block; width: 7px; height: 7px; border-radius: 50%; background: currentColor; opacity: .85; margin-right: 6px; vertical-align: 1px; }

        .vacio-compacto { display: flex; align-items: center; gap: 16px; padding: 8px 4px; }
        .vacio-compacto .ico { width: 48px; height: 48px; border-radius: 14px; display: grid; place-items: center; font-size: 20px; color: var(--tenue); background: #f3f6f4; border: 1px dashed #d3ddd7; flex-shrink: 0; }
        .vacio-compacto p { margin: 0; }
        @media (max-width: 1200px) { .estados { grid-template-columns: repeat(2, 1fr); } .camas-resumen { grid-template-columns: 1fr; } }
    </style>
    <style>
        /* ===== Componentes compartidos entre roles (solo presentación) ===== */
        .tarjeta-seccion { --ts: var(--cies); --tsb: #f1f7f3; --tsl: var(--cies-borde); position: relative; padding: 0 !important; overflow: hidden; border-radius: 18px; margin-bottom: 24px; }
        .tarjeta-seccion.naranja { --ts: var(--naranja); --tsb: #fbf3ec; --tsl: #f0dccb; }
        .tarjeta-seccion::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 4px; background: var(--ts); opacity: .85; z-index: 1; }
        .ts-cab { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding: 20px 22px 14px; border-bottom: 1px solid var(--tsl);
            background: linear-gradient(180deg, var(--tsb) 0%, #fff 100%); }
        .ts-cab h2 { display: flex; align-items: center; gap: 12px; margin: 0 !important; font-size: 18px; color: var(--titulo); }
        .ts-cab h2 > i { width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; font-size: 16px; margin: 0 !important; background: var(--ts); color: #fff !important;
            box-shadow: 0 6px 14px -8px var(--ts); }
        .ts-cab .cuenta { font-size: 12px; font-weight: 700; color: var(--suave); background: #fff; border: 1px solid var(--borde); padding: 4px 10px; border-radius: 999px; }
        .ts-cuerpo { padding: 16px 22px 20px; overflow-x: auto; }
        .ts-cuerpo > table, .ts-cuerpo > .tabla > table { border: 1px solid var(--tsl); border-radius: 14px; border-collapse: separate; border-spacing: 0; overflow: hidden; }
        .tarjeta-seccion th { background: linear-gradient(180deg, color-mix(in srgb, var(--tsb) 80%, #e2eee6), var(--tsb)); color: color-mix(in srgb, var(--ts) 75%, #1f2a24); }
        .tarjeta-seccion tbody tr:nth-child(even) td { background: #fafcfb; }
        .tarjeta-seccion tbody tr:hover td { background: color-mix(in srgb, var(--tsb) 70%, #fff); }
        .tarjeta-seccion tbody tr:hover td:first-child { box-shadow: inset 3px 0 0 var(--ts); }
        .tarjeta-seccion td { vertical-align: middle; }
        .ts-vacio { padding: 34px 10px 30px; display: flex; flex-direction: column; align-items: center; gap: 10px; text-align: center; color: var(--suave); font-size: 14.5px; }
        .ts-vacio i { width: 58px; height: 58px; border-radius: 50%; display: grid; place-items: center; font-size: 22px; background: var(--tsb, var(--cies-bg)); color: var(--ts, var(--cies)); margin: 0 !important;
            box-shadow: 0 0 0 8px color-mix(in srgb, var(--tsb, #eef5f0) 55%, #fff); }
        .fecha-hora { display: flex; flex-direction: column; line-height: 1.3; white-space: nowrap; }
        .fecha-hora .f-dia { font-weight: 700; color: var(--titulo); }
        .fecha-hora .f-hora, .fecha-hora small { font-size: 12px; color: var(--suave); font-weight: 500; }
        .persona .datos small, .persona .datos .sub2 { display: block; font-size: 12px; color: var(--suave); margin-top: 2px; font-weight: 500; }
        .btn.sm.doc-pdf { color: #a63a2f; border-color: #efc6bf; background: #fff; }
        .btn.sm.doc-pdf:hover { background: #fdf1ef; border-color: #e3a59b; color: #a63a2f; }
        p.rango-actual { display: inline-flex; align-items: center; gap: 8px; margin: -6px 0 18px; padding: 6px 12px; border-radius: 999px; background: var(--cies-bg); border: 1px solid var(--cies-borde); color: var(--cies-prof); font-size: 13px; font-weight: 700; }
        .lista-card td.acciones, .tarjeta-seccion td.acciones { display: table-cell; white-space: nowrap; }
        .lista-card td.acciones > .btn + .btn, .tarjeta-seccion td.acciones > .btn + .btn { margin-left: 6px; }
        .kpis.cinco { grid-template-columns: repeat(5, minmax(0, 1fr)); }
        @media (max-width: 1400px) { .kpis.cinco { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 900px) { .kpis.cinco { grid-template-columns: 1fr 1fr; } }
    </style>
    @stack('head')
</head>
<body>
    @include('partials.precarga')
    @php
        $rol = auth()->user()->COD_ROL;
        $iconosRol = [
            'ROL001' => 'fa-user-shield', 'ROL002' => 'fa-clipboard-check', 'ROL003' => 'fa-user-doctor',
            'ROL004' => 'fa-user-nurse', 'ROL005' => 'fa-cash-register', 'ROL006' => 'fa-user',
            'ROL007' => 'fa-flask', 'ROL008' => 'fa-prescription-bottle-medical', 'ROL009' => 'fa-magnifying-glass-chart',
        ];
    @endphp
    <aside>
        <a class="marca" href="{{ route(config('roles.' . $rol . '.ruta')) }}" title="Clínica CIES">
            <img src="{{ asset('images/logo-cies.png') }}" alt="CIES · Salud sexual, salud reproductiva, salud integral">
        </a>
        <nav>
            @if ($rol === 'ROL001')
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'activo' : '' }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>

                <div class="nav-titulo">Gestión</div>
                <a href="{{ route('admin.usuarios') }}" class="{{ request()->routeIs('admin.usuarios*') ? 'activo' : '' }}">
                    <i class="fas fa-users"></i> Usuarios
                </a>
                <a href="{{ route('admin.empleados') }}" class="{{ request()->routeIs('admin.empleados*') ? 'activo' : '' }}">
                    <i class="fas fa-id-badge"></i> Empleados
                </a>
                <a href="{{ route('admin.pacientes') }}" class="{{ request()->routeIs('admin.pacientes*') ? 'activo' : '' }}">
                    <i class="fas fa-user-injured"></i> Pacientes
                </a>
                <a href="{{ route('admin.citas') }}" class="{{ request()->routeIs('admin.citas*') ? 'activo' : '' }}">
                    <i class="fas fa-calendar-check"></i> Citas
                </a>
                <a href="{{ route('admin.caja') }}" class="{{ request()->routeIs('admin.caja*') ? 'activo' : '' }}">
                    <i class="fas fa-cash-register"></i> Caja
                </a>
                <a href="{{ route('admin.internacion') }}" class="{{ request()->routeIs('admin.internacion*') ? 'activo' : '' }}">
                    <i class="fas fa-bed"></i> Internación
                </a>
                <a href="{{ route('admin.recomendador') }}" class="{{ request()->routeIs('admin.recomendador*') ? 'activo' : '' }}">
                    <i class="fas fa-chart-line"></i> Planificación de camas
                </a>

                <div class="nav-titulo">Reportes</div>
                <a href="{{ route('admin.reportes') }}" class="{{ request()->routeIs('admin.reportes*') ? 'activo' : '' }}">
                    <i class="fas fa-chart-pie"></i> Reportes de atención
                </a>
                <a href="{{ route('reportes.pacientes') }}" class="{{ request()->routeIs('reportes.*') ? 'activo' : '' }}">
                    <i class="fas fa-file-medical"></i> Reporte por paciente
                </a>

                <div class="nav-titulo">Control</div>
                <a href="{{ route('admin.auditoria') }}" class="{{ request()->routeIs('admin.auditoria*') ? 'activo' : '' }}">
                    <i class="fas fa-clipboard-list"></i> Auditoría
                </a>
                <a href="{{ route('admin.configuracion') }}" class="{{ request()->routeIs('admin.configuracion*') ? 'activo' : '' }}">
                    <i class="fas fa-sliders"></i> Configuración
                </a>
            @elseif ($rol === 'ROL009')
                <div class="nav-titulo">Control</div>
                <a href="{{ route('admin.auditoria') }}" class="{{ request()->routeIs('admin.auditoria*') ? 'activo' : '' }}">
                    <i class="fas fa-clipboard-list"></i> Auditoría
                </a>
            @elseif ($rol === 'ROL007')
                <a href="{{ route('laboratorio.dashboard') }}" class="activo">
                    <i class="fas fa-flask"></i> Órdenes de examen
                </a>
            @elseif ($rol === 'ROL008')
                <a href="{{ route('farmacia.dashboard') }}" class="{{ request()->routeIs('farmacia.dashboard', 'farmacia.receta', 'farmacia.despachar') ? 'activo' : '' }}">
                    <i class="fas fa-prescription-bottle-medical"></i> Recetas
                </a>
                <a href="{{ route('farmacia.lotes') }}" class="{{ request()->routeIs('farmacia.lotes*') ? 'activo' : '' }}">
                    <i class="fas fa-boxes-stacked"></i> Lotes y stock
                </a>
                <a href="{{ route('farmacia.ventas') }}" class="{{ request()->routeIs('farmacia.ventas*') ? 'activo' : '' }}">
                    <i class="fas fa-cash-register"></i> Venta en mostrador
                </a>
            @elseif ($rol === 'ROL004')
                <a href="{{ route('enfermeria.internados') }}" class="{{ request()->routeIs('enfermeria.internados', 'enfermeria.internaciones.*') ? 'activo' : '' }}">
                    <i class="fas fa-bed-pulse"></i> Pacientes internados
                </a>
                <a href="{{ route('enfermeria.dashboard') }}" class="{{ request()->routeIs('enfermeria.dashboard') ? 'activo' : '' }}">
                    <i class="fas fa-hand-holding-medical"></i> Insumos de familiares
                </a>
                <a href="{{ route('enfermeria.insumos.crear') }}" class="{{ request()->routeIs('enfermeria.insumos.crear') ? 'activo' : '' }}">
                    <i class="fas fa-plus"></i> Registrar insumo
                </a>
                <a href="{{ route('enfermeria.camas') }}" class="{{ request()->routeIs('enfermeria.camas') ? 'activo' : '' }}">
                    <i class="fas fa-bed"></i> Camas e internación
                </a>
            @elseif ($rol === 'ROL002')
                <a href="{{ route('recepcion.dashboard') }}" class="{{ request()->routeIs('recepcion.dashboard') ? 'activo' : '' }}">
                    <i class="fas fa-clipboard-check"></i> Citas de hoy
                </a>
                <a href="{{ route('recepcion.pacientes') }}" class="{{ request()->routeIs('recepcion.pacientes*', 'recepcion.paciente', 'recepcion.reprogramar') ? 'activo' : '' }}">
                    <i class="fas fa-users"></i> Pacientes
                </a>
                <a href="{{ route('reportes.pacientes') }}" class="{{ request()->routeIs('reportes.*') ? 'activo' : '' }}">
                    <i class="fas fa-file-medical"></i> Reporte por paciente
                </a>
            @elseif ($rol === 'ROL005')
                <a href="{{ route('caja.dashboard') }}" class="activo">
                    <i class="fas fa-cash-register"></i> Caja
                </a>
            @elseif ($rol === 'ROL003')
                <a href="{{ route('medico.dashboard') }}#citas-hoy" class="{{ request()->routeIs('medico.dashboard') ? 'activo' : '' }}">
                    <i class="fas fa-calendar-day"></i> Citas de hoy
                </a>
                <a href="{{ route('medico.dashboard') }}#agenda">
                    <i class="fas fa-calendar-alt"></i> Mi agenda
                </a>
                <a href="{{ route('medico.historia.buscar') }}" class="{{ request()->routeIs('medico.historia*') ? 'activo' : '' }}">
                    <i class="fas fa-folder-open"></i> Historias clínicas
                </a>
                <a href="{{ route('medico.interconsultas') }}" class="{{ request()->routeIs('medico.interconsultas*') ? 'activo' : '' }}">
                    <i class="fas fa-share-from-square"></i> Interconsultas
                </a>
                <a href="{{ route('medico.estadisticas') }}" class="{{ request()->routeIs('medico.estadisticas') ? 'activo' : '' }}">
                    <i class="fas fa-chart-pie"></i> Mis estadísticas
                </a>
                <a href="{{ route('reportes.pacientes') }}" class="{{ request()->routeIs('reportes.*') ? 'activo' : '' }}">
                    <i class="fas fa-file-medical"></i> Reporte de mis pacientes
                </a>
                @if (request()->routeIs('medico.atender'))
                    <a href="{{ url()->current() }}" class="activo">
                        <i class="fas fa-stethoscope"></i> Atención en curso
                    </a>
                @endif
            @elseif ($rol === 'ROL006')
                @php $enPanel = request()->routeIs('paciente.dashboard'); @endphp
                <a href="{{ route('paciente.dashboard') }}#inicio" data-seccion="inicio" class="{{ $enPanel ? 'activo' : '' }}">
                    <i class="fas fa-home"></i> Inicio
                </a>

                <div class="nav-titulo">Mi atención</div>
                <a href="{{ route('paciente.dashboard') }}#mis-citas" data-seccion="mis-citas"
                   class="{{ request()->routeIs('paciente.citas.*') ? 'activo' : '' }}">
                    <i class="fas fa-calendar-check"></i> Mis citas
                </a>
                <a href="{{ route('paciente.dashboard') }}#mi-historial" data-seccion="mi-historial">
                    <i class="fas fa-file-medical"></i> Mi historial
                </a>
                <a href="{{ route('paciente.dashboard') }}#mis-recetas" data-seccion="mis-recetas">
                    <i class="fas fa-prescription"></i> Mis recetas
                </a>
                <a href="{{ route('paciente.dashboard') }}#mis-resultados" data-seccion="mis-resultados">
                    <i class="fas fa-vials"></i> Mis resultados
                </a>

                <div class="nav-titulo">Mi cuenta</div>
                <a href="{{ route('paciente.dashboard') }}#mis-pagos" data-seccion="mis-pagos">
                    <i class="fas fa-receipt"></i> Mis pagos
                </a>
                <a href="{{ route('paciente.dashboard') }}#mis-insumos" data-seccion="mis-insumos">
                    <i class="fas fa-hand-holding-medical"></i> Insumos entregados
                </a>
                <a href="{{ route('paciente.dashboard') }}#mi-perfil" data-seccion="mi-perfil">
                    <i class="fas fa-user-circle"></i> Mi perfil
                </a>
                <a href="{{ route('paciente.reporte') }}" class="{{ request()->routeIs('paciente.reporte') ? 'activo' : '' }}">
                    <i class="fas fa-file-medical"></i> Mi reporte
                </a>
            @endif

            <div class="nav-titulo">General</div>
            <a href="{{ route('notificaciones') }}" class="{{ request()->routeIs('notificaciones') ? 'activo' : '' }}">
                <i class="fas fa-bell"></i> Notificaciones
            </a>
        </nav>
        <div class="pie-lateral">
            CIES · Salud sexual, salud reproductiva, salud integral<br>
            &copy; {{ date('Y') }} Clínica CIES
        </div>
    </aside>

    <div class="contenido">
        <header>
            <span class="titulo">
                @hasSection('encabezado')
                    @yield('encabezado')
                @else
                    Panel de {{ config('roles.' . $rol . '.nombre') }}
                @endif
                <small>@yield('titulo')</small>
            </span>
            <div class="quien">
                @php
                    $nuevas = \Illuminate\Support\Facades\DB::table('NOTIFICACION')
                        ->where('COD_USR', auth()->user()->COD_USR)->where('CAN_NOT', 'Sistema')->where('EST_NOT', 'Enviada')->count();
                @endphp
                <a href="{{ route('notificaciones') }}" title="Notificaciones" class="campana">
                    <i class="fas fa-bell"></i>
                    @if ($nuevas > 0)
                        <span class="cuenta">{{ $nuevas }}</span>
                    @endif
                </a>
                <span class="usuario"><span class="av"><i class="fas {{ $iconosRol[$rol] ?? 'fa-user' }}"></i></span><span><b>{{ auth()->user()->USR_USR }}</b><small>{{ config('roles.' . $rol . '.nombre') }}</small></span></span>
                <form method="POST" action="{{ route('logout') }}" id="form-logout">
                    @csrf
                    <button type="submit"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</button>
                </form>
            </div>
        </header>
        <main>
            @if (session('ok'))
                <div class="alerta ok"><i class="fas fa-circle-check"></i> {{ session('ok') }}</div>
            @endif
            @if (session('aviso'))
                <div class="alerta aviso"><i class="fas fa-triangle-exclamation"></i> {{ session('aviso') }}</div>
            @endif
            @if ($errors->any())
                <div class="alerta error">
                    @foreach ($errors->all() as $mensaje)
                        <div><i class="fas fa-circle-exclamation"></i> {{ $mensaje }}</div>
                    @endforeach
                </div>
            @endif

            @yield('contenido')
        </main>
    </div>
    <div id="aviso-inactividad" role="alert">
        <strong><i class="fas fa-clock"></i> Tu sesión se cerrará por inactividad</strong>
        <p style="margin: 6px 0 10px; color: var(--suave);">Quedan <span id="seg-inactividad">60</span> s. Mueve el mouse o pulsa una tecla para seguir.</p>
    </div>
    <script>
    // RN06 / RNF014: cierre de sesión por inactividad del usuario (minutos configurables por el administrador)
    (function () {
        const limite = {{ (int) config('session.lifetime') }} * 60 * 1000, aviso = 60 * 1000;
        const caja = document.getElementById('aviso-inactividad'), seg = document.getElementById('seg-inactividad');
        let ultimo = Date.now();
        ['mousemove', 'keydown', 'click', 'scroll', 'touchstart'].forEach(ev =>
            document.addEventListener(ev, () => { ultimo = Date.now(); caja.style.display = 'none'; }, { passive: true }));
        setInterval(() => {
            const resta = limite - (Date.now() - ultimo);
            if (resta <= 0) { document.getElementById('form-logout').submit(); return; }
            if (resta <= aviso) { caja.style.display = 'block'; seg.textContent = Math.ceil(resta / 1000); }
        }, 1000);
    })();

    // RNF008: las zonas marcadas con data-vivo se actualizan solas (camas, agenda, stock) cada pocos segundos,
    // sin recargar la página; se pausa si el usuario está escribiendo o tiene un formulario abierto.
    (function () {
        const zonas = () => document.querySelectorAll('[data-vivo]');
        if (!zonas().length) return;
        let sucio = false;
        document.addEventListener('input', e => { if (e.target.closest('[data-vivo]')) sucio = true; });
        document.addEventListener('submit', () => { sucio = true; });
        setInterval(async () => {
            if (document.hidden || sucio) return;
            const activo = document.activeElement;
            const ocupado = [...zonas()].some(z => (activo && activo !== document.body && z.contains(activo)
                && /INPUT|SELECT|TEXTAREA/.test(activo.tagName)) || z.querySelector('details[open]'));
            if (ocupado) return;
            try {
                const r = await fetch(location.href, { headers: { 'X-Vivo': '1' }, credentials: 'same-origin' });
                if (!r.ok || r.redirected) return;
                const nuevas = new DOMParser().parseFromString(await r.text(), 'text/html').querySelectorAll('[data-vivo]');
                zonas().forEach((z, i) => {
                    if (nuevas[i] && nuevas[i].innerHTML !== z.innerHTML) {
                        z.innerHTML = nuevas[i].innerHTML;
                        z.dispatchEvent(new CustomEvent('vivo:actualizado', { bubbles: true }));
                    }
                });
            } catch (e) { /* sin conexión: se reintenta en el próximo ciclo */ }
        }, {{ (int) config('cies.refresco_segundos', 5) }} * 1000);
    })();
    </script>
    @include('partials.tablas-herramientas')
    <script>
    // Formularios con data-avisos: los campos obligatorios vacíos se marcan en la página (en lugar de la burbuja del navegador).
    // No cambia qué se valida ni cuándo se envía: el navegador sigue impidiendo el envío igual que antes.
    (function () {
        document.querySelectorAll('form[data-avisos]').forEach(function (f) {
            f.querySelectorAll('[required]').forEach(function (c) {
                var lab = c.id ? f.querySelector('label[for="' + c.id + '"]') : null;
                if (lab && !lab.querySelector('.obl')) lab.insertAdjacentHTML('beforeend', '<span class="obl" aria-hidden="true">*</span>');
            });
            var aviso = f.querySelector('.aviso-faltan'), pendiente = false;
            function mensaje(c) {
                var sig = c.nextElementSibling;
                if (sig && sig.classList.contains('msg-error')) sig.remove();
                if (!c.validity.valid) {
                    c.classList.add('campo-error'); c.classList.remove('campo-ok');
                    var d = document.createElement('div'); d.className = 'msg-error';
                    d.innerHTML = '<i class="fas fa-circle-exclamation"></i>';
                    d.appendChild(document.createTextNode(c.validity.valueMissing ? 'Completa este campo' : c.validationMessage));
                    c.insertAdjacentElement('afterend', d);
                    return false;
                }
                c.classList.remove('campo-error'); if (c.value) c.classList.add('campo-ok');
                return true;
            }
            function contar() {
                var n = f.querySelectorAll('.campo-error').length;
                if (!aviso) return;
                aviso.classList.toggle('on', n > 0);
                var b = aviso.querySelector('.n-faltan'); if (b) b.textContent = n;
            }
            f.addEventListener('invalid', function (e) {
                e.preventDefault();
                mensaje(e.target);
                if (!pendiente) {
                    pendiente = true;
                    setTimeout(function () {
                        pendiente = false; contar();
                        var primero = f.querySelector('.campo-error');
                        if (primero) { primero.focus({ preventScroll: true }); primero.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
                    }, 0);
                }
            }, true);
            ['input', 'change'].forEach(function (ev) {
                f.addEventListener(ev, function (e) {
                    var c = e.target;
                    if (c.classList && (c.classList.contains('campo-error') || c.classList.contains('campo-ok'))) { mensaje(c); contar(); }
                });
            });
        });
    })();
    </script>
    @stack('scripts')
</body>
</html>
