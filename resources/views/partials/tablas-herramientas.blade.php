{{--
    Herramientas automáticas para todas las tablas del sistema: buscador, listas desplegables (estado, médico, servicio…), rango de fechas
    (si la tabla tiene una columna de fecha) y exportación a PDF y Excel de lo que se ve filtrado.
    No se aplica a tablas que ya traen sus filtros del servidor (.filtros-lista) ni a las que tengan data-sin-herramientas.
--}}
<style>
    .tabla-herr { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; margin: 0 0 14px; font-size: 13px; }
    .tabla-herr label { display: block; font-size: 11px; font-weight: 700; color: #5f6b65; text-transform: uppercase; letter-spacing: .04em; margin-bottom: 4px; }
    .tabla-herr input { padding: 8px 10px; border: 1.5px solid #cfd9d3; border-radius: 9px; font: inherit; font-size: 13.5px; background: #fff; }
    .tabla-herr input[type=search] { min-width: 220px; }
    .tabla-herr select { padding: 8px 10px; border: 1.5px solid #cfd9d3; border-radius: 9px; font: inherit; font-size: 13.5px; background: #fff; max-width: 230px; }
    .tabla-herr input:focus, .tabla-herr select:focus { outline: none; border-color: #4c7d5f; box-shadow: 0 0 0 3px rgba(76,125,95,.18); }
    .tabla-herr .th-cuenta { margin-left: auto; align-self: center; color: #5f6b65; font-size: 12px; font-weight: 600; }
    .tabla-herr button { cursor: pointer; }
    .tabla-herr .btn[data-fmt=pdf] { color: #b42323; border-color: #f0c2c2; background: #fff; }
    .tabla-herr .btn[data-fmt=pdf]:hover { background: #fdeeee; border-color: #e08a8a; color: #b42323; }
    .tabla-herr .btn[data-fmt=xlsx] { color: #1f6b3d; border-color: #b9dcc6; background: #fff; }
    .tabla-herr .btn[data-fmt=xlsx]:hover { background: #e8f5ed; border-color: #5fae7d; color: #1f6b3d; }
    /* Paginado (solo interfaz: la búsqueda, los filtros y la exportación siguen usando todas las filas filtradas) */
    .tabla-pag { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px 16px; margin: 14px 0 2px; font-size: 13px; color: #5f6b65; }
    .tabla-pag[hidden] { display: none; }
    .tabla-pag .tp-info b { color: #1f2a24; }
    .tabla-pag .tp-tam { display: inline-flex; align-items: center; gap: 8px; }
    .tabla-pag .tp-tam select { padding: 6px 8px; border: 1.5px solid #cfd9d3; border-radius: 8px; font: inherit; font-size: 13px; background: #fff; }
    .tabla-pag .tp-nav { display: inline-flex; align-items: center; gap: 4px; flex-wrap: wrap; }
    .tabla-pag .tp-nav button { min-width: 36px; height: 36px; padding: 0 10px; border: 1.5px solid #d3ddd6; border-radius: 9px; background: #fff; color: #2f5a40;
        font: 700 13.5px 'Inter', system-ui, sans-serif; cursor: pointer; transition: background .15s, border-color .15s; }
    .tabla-pag .tp-nav button:hover:not(:disabled) { background: #e6f1ea; border-color: #4c7d5f; }
    .tabla-pag .tp-nav button.on { background: #4c7d5f; border-color: #4c7d5f; color: #fff; }
    .tabla-pag .tp-nav button:disabled { opacity: .45; cursor: default; }
    .tabla-pag .tp-nav .tp-pts { padding: 0 4px; color: #8a948f; }
</style>
<script>
(function () {
    const URL_EXPORTAR = @json(route('exportar.tabla'));
    const TOKEN = @json(csrf_token());
    const RE_FECHA = /(\d{2})\/(\d{2})\/(\d{4})/;
    const norm = s => s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
    const texto = celda => {
        const c = celda.cloneNode(true);
        c.querySelectorAll('form, button, .btn, script, style').forEach(e => e.remove());
        return c.textContent.replace(/\s+/g, ' ').trim();
    };
    // Texto principal de la celda (sin el subtítulo <small>): «Dr Carlos Fernández Copa» en vez de «… Medicina General»
    const principal = celda => {
        const c = celda.cloneNode(true);
        c.querySelectorAll('form, button, .btn, script, style, small').forEach(e => e.remove());
        return c.textContent.replace(/\s+/g, ' ').trim() || texto(celda);
    };
    const esc = s => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');
    const aIso = s => { const m = RE_FECHA.exec(s); return m ? m[3] + '-' + m[2] + '-' + m[1] : null; };
    // Paginado: filas por página (se recuerda en este navegador)
    const TAMANOS = [10, 25, 50, 100];
    let tamPref = 25;
    try { const v = parseInt(localStorage.getItem('cies.filasPorPagina'), 10); if (TAMANOS.includes(v) || v === 0) tamPref = v; } catch (e) {}

    function tituloDe(t) {
        const sec = t.closest('section, .card');
        let h = sec && sec.querySelector('h2, h3');
        if (!h) {
            let p = (t.closest('.card, .tabla') || t).previousElementSibling;
            while (p) { if (/^H[1-3]$/.test(p.tagName)) { h = p; break; } p = p.previousElementSibling; }
        }
        h = h || document.querySelector('h1');
        return h ? h.textContent.replace(/\s+/g, ' ').trim() : document.title;
    }

    function yaTieneFiltros(t) {
        const bloque = t.closest('section, .card');
        if (bloque && bloque.querySelector('.filtros-lista')) return true;
        const envoltorio = t.closest('.card, .tabla') || t;
        const previo = envoltorio.previousElementSibling;
        return !!(previo && previo.classList.contains('filtros-lista'));
    }

    function preparar(t) {
        if (t.dataset.herr || t.hasAttribute('data-sin-herramientas') || t.closest('[data-sin-herramientas], .filtros-lista')) return;
        if (t.parentElement.closest('table') || !t.tHead || yaTieneFiltros(t)) return;

        const cuerpo = t.tBodies[0];
        if (!cuerpo) return;
        const heads = Array.from(t.tHead.rows[t.tHead.rows.length - 1].cells);
        const filas = () => Array.from(cuerpo.rows).filter(r => !(r.cells.length === 1 && heads.length > 1));
        if (filas().length < 3) return;
        t.dataset.herr = '1';

        const nombres = heads.map(h => h.textContent.replace(/\s+/g, ' ').trim());
        // Columna de fecha: la primera donde la mayoría de las filas trae dd/mm/aaaa
        let colFecha = -1;
        for (let i = 0; i < heads.length && colFecha < 0; i++) {
            const con = filas().filter(r => r.cells[i] && RE_FECHA.test(texto(r.cells[i]))).length;
            if (con >= Math.ceil(filas().length / 2)) colFecha = i;
        }

        // Listas desplegables: una por cada columna con pocos valores que se repiten (estado, médico, servicio…)
        const listas = [];
        heads.forEach((_, i) => {
            if (i === colFecha || !nombres[i] || /^acciones?$/i.test(nombres[i])) return;
            const vals = filas().map(r => r.cells[i] ? principal(r.cells[i]) : '').filter(v => v !== '');
            const unicos = Array.from(new Set(vals));
            if (unicos.length < 2 || unicos.length > 40 || unicos.length * 2 > vals.length || unicos.some(v => v.length > 70)) return;
            unicos.sort((a, b) => a.localeCompare(b, 'es'));
            listas.push({ i, nombre: nombres[i], unicos });
        });

        const bar = document.createElement('div');
        bar.className = 'tabla-herr';
        bar.innerHTML =
            '<div><label>Buscar</label><input type="search" placeholder="Escribe para buscar…"></div>' +
            listas.map(l => '<div><label>' + esc(l.nombre) + '</label><select data-col="' + l.i + '"><option value="">Todos</option>' +
                l.unicos.map(v => '<option value="' + esc(v) + '">' + esc(v) + '</option>').join('') + '</select></div>').join('') +
            (colFecha >= 0 ? '<div><label>Desde</label><input type="date" data-d></div><div><label>Hasta</label><input type="date" data-h></div>' : '') +
            '<button type="button" class="btn" data-limpiar><i class="fas fa-eraser"></i> Limpiar</button>' +
            '<button type="button" class="btn" data-fmt="pdf"><i class="fas fa-file-pdf"></i> PDF</button>' +
            '<button type="button" class="btn" data-fmt="xlsx"><i class="fas fa-file-excel"></i> Excel</button>' +
            '<span class="th-cuenta"></span>';
        const ref = t.closest('.tabla') || t;
        ref.parentNode.insertBefore(bar, ref);

        // Barra de paginado debajo de la tabla
        const pag = document.createElement('div');
        pag.className = 'tabla-pag';
        pag.hidden = true;
        pag.innerHTML = '<span class="tp-info"></span>' +
            '<span class="tp-tam">Filas por página <select>' + TAMANOS.map(n => '<option value="' + n + '">' + n + '</option>').join('') +
            '<option value="0">Todas</option></select></span>' +
            '<span class="tp-nav"></span>';
        ref.parentNode.insertBefore(pag, ref.nextSibling);
        const selTam = pag.querySelector('select');
        selTam.value = String(tamPref);
        let pagina = 1;

        const q = bar.querySelector('input[type=search]');
        const d = bar.querySelector('[data-d]');
        const h = bar.querySelector('[data-h]');
        const cuenta = bar.querySelector('.th-cuenta');
        const sels = Array.from(bar.querySelectorAll('select[data-col]'));

        function paginar() {
            const todas = filas();
            todas.forEach(r => { if (r.dataset.thOk !== '1') r.style.display = 'none'; });
            const ok = todas.filter(r => r.dataset.thOk === '1');
            const tam = parseInt(selTam.value, 10) || 0;
            const paginas = tam ? Math.max(1, Math.ceil(ok.length / tam)) : 1;
            pagina = Math.min(Math.max(1, pagina), paginas);
            const ini = tam ? (pagina - 1) * tam : 0;
            const fin = tam ? Math.min(ini + tam, ok.length) : ok.length;
            ok.forEach((r, i) => { r.style.display = (i >= ini && i < fin) ? '' : 'none'; });
            // Solo se muestra cuando hay más filas que el tamaño más chico
            pag.hidden = ok.length <= TAMANOS[0];
            pag.querySelector('.tp-info').innerHTML = ok.length
                ? 'Mostrando <b>' + (ini + 1) + '–' + fin + '</b> de <b>' + ok.length + '</b>' : 'Sin resultados';
            const nav = pag.querySelector('.tp-nav');
            if (paginas <= 1) { nav.innerHTML = ''; return; }
            const nums = new Set([1, paginas, pagina - 1, pagina, pagina + 1]);
            if (pagina <= 3) [2, 3, 4].forEach(n => nums.add(n));
            if (pagina >= paginas - 2) [paginas - 1, paginas - 2, paginas - 3].forEach(n => nums.add(n));
            const lista = Array.from(nums).filter(n => n >= 1 && n <= paginas).sort((a, b) => a - b);
            let html = '<button type="button" data-p="' + (pagina - 1) + '" aria-label="Página anterior"' + (pagina === 1 ? ' disabled' : '') + '><i class="fas fa-chevron-left"></i></button>';
            lista.forEach((n, k) => {
                if (k && n - lista[k - 1] > 1) html += '<span class="tp-pts">…</span>';
                html += '<button type="button" data-p="' + n + '"' + (n === pagina ? ' class="on" aria-current="page"' : '') + '>' + n + '</button>';
            });
            html += '<button type="button" data-p="' + (pagina + 1) + '" aria-label="Página siguiente"' + (pagina === paginas ? ' disabled' : '') + '><i class="fas fa-chevron-right"></i></button>';
            nav.innerHTML = html;
        }
        pag.addEventListener('click', e => {
            const b = e.target.closest('button[data-p]');
            if (!b || b.disabled) return;
            pagina = parseInt(b.dataset.p, 10);
            paginar();
            const arriba = bar.getBoundingClientRect().top;
            if (arriba < 0) bar.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
        selTam.addEventListener('change', () => {
            tamPref = parseInt(selTam.value, 10) || 0;
            try { localStorage.setItem('cies.filasPorPagina', String(tamPref)); } catch (e) {}
            pagina = 1;
            paginar();
        });

        function aplicar() {
            const busca = norm(q.value.trim());
            let visibles = 0;
            const todas = filas();
            pagina = 1;
            todas.forEach(r => {
                let ok = !busca || norm(r.textContent.replace(/\s+/g, ' ')).includes(busca);
                if (ok) ok = sels.every(s => !s.value || (r.cells[+s.dataset.col] && principal(r.cells[+s.dataset.col]) === s.value));
                if (ok && colFecha >= 0 && (d.value || h.value)) {
                    const f = aIso(texto(r.cells[colFecha]));
                    ok = !!f && (!d.value || f >= d.value) && (!h.value || f <= h.value);
                }
                r.dataset.thOk = ok ? '1' : '0';
                if (ok) visibles++;
            });
            cuenta.textContent = visibles === todas.length ? todas.length + ' registros' : visibles + ' de ' + todas.length;
            paginar();
        }
        [q, d, h].forEach(i => i && i.addEventListener('input', aplicar));
        sels.forEach(s => s.addEventListener('change', aplicar));
        bar.querySelector('[data-limpiar]').addEventListener('click', () => { q.value = ''; sels.forEach(s => s.value = ''); if (d) d.value = ''; if (h) h.value = ''; aplicar(); });

        function exportar(formato) {
            // Se exportan todas las filas que cumplen los filtros, no solo la página que se ve
            const visibles = filas().filter(r => r.dataset.thOk === '1');
            // Se omiten columnas sin título (botones) y las de acciones
            const idx = heads.map((_, i) => i).filter(i => nombres[i] && !/^acciones?$/i.test(nombres[i])
                && visibles.some(r => r.cells[i] && texto(r.cells[i]) !== ''));
            const partes = [];
            if (q.value.trim()) partes.push('búsqueda «' + q.value.trim() + '»');
            sels.forEach(s => { if (s.value) partes.push(nombres[+s.dataset.col] + ': ' + s.value); });
            if (d && d.value) partes.push('desde ' + d.value.split('-').reverse().join('/'));
            if (h && h.value) partes.push('hasta ' + h.value.split('-').reverse().join('/'));
            const datos = {
                titulo: tituloDe(t),
                filtro: partes.join(', '),
                columnas: idx.map(i => nombres[i]),
                filas: visibles.map(r => idx.map(i => r.cells[i] ? texto(r.cells[i]) : '')),
            };
            const f = document.createElement('form');
            f.method = 'POST'; f.action = URL_EXPORTAR; f.target = formato === 'pdf' ? '_blank' : '_self'; f.style.display = 'none';
            [['_token', TOKEN], ['formato', formato], ['datos', JSON.stringify(datos)]].forEach(([n, v]) => {
                const i = document.createElement('input'); i.type = 'hidden'; i.name = n; i.value = v; f.appendChild(i);
            });
            document.body.appendChild(f); f.submit(); f.remove();
        }
        bar.querySelectorAll('[data-fmt]').forEach(b => b.addEventListener('click', () => exportar(b.dataset.fmt)));
        aplicar();
    }

    function iniciar() { document.querySelectorAll('table').forEach(preparar); }
    iniciar();
    // Las secciones que se refrescan en vivo (data-vivo) vuelven a recibir sus herramientas
    new MutationObserver(() => iniciar()).observe(document.body, { childList: true, subtree: true });
})();
</script>
