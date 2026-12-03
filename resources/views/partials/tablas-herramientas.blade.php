{{--
    Herramientas automáticas para todas las tablas del sistema: buscador, listas desplegables (estado, médico, servicio…), rango de fechas
    (si la tabla tiene una columna de fecha) y exportación a PDF y Excel de lo que se ve filtrado.
    No se aplica a tablas que ya traen sus filtros del servidor (.filtros-lista) ni a las que tengan data-sin-herramientas.
--}}
<style>
    .tabla-herr { display: flex; flex-wrap: wrap; gap: 8px; align-items: flex-end; margin: 0 0 10px; font-size: 13px; }
    .tabla-herr label { display: block; font-size: 11px; color: #64748b; }
    .tabla-herr input { padding: 6px 9px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; }
    .tabla-herr input[type=search] { min-width: 220px; }
    .tabla-herr select { padding: 6px 9px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #fff; max-width: 230px; }
    .tabla-herr .th-cuenta { margin-left: auto; color: #64748b; font-size: 12px; }
    .tabla-herr button { cursor: pointer; }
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

        const q = bar.querySelector('input[type=search]');
        const d = bar.querySelector('[data-d]');
        const h = bar.querySelector('[data-h]');
        const cuenta = bar.querySelector('.th-cuenta');
        const sels = Array.from(bar.querySelectorAll('select[data-col]'));

        function aplicar() {
            const busca = norm(q.value.trim());
            let visibles = 0;
            const todas = filas();
            todas.forEach(r => {
                let ok = !busca || norm(r.textContent.replace(/\s+/g, ' ')).includes(busca);
                if (ok) ok = sels.every(s => !s.value || (r.cells[+s.dataset.col] && principal(r.cells[+s.dataset.col]) === s.value));
                if (ok && colFecha >= 0 && (d.value || h.value)) {
                    const f = aIso(texto(r.cells[colFecha]));
                    ok = !!f && (!d.value || f >= d.value) && (!h.value || f <= h.value);
                }
                r.style.display = ok ? '' : 'none';
                if (ok) visibles++;
            });
            cuenta.textContent = visibles === todas.length ? todas.length + ' registros' : visibles + ' de ' + todas.length;
        }
        [q, d, h].forEach(i => i && i.addEventListener('input', aplicar));
        sels.forEach(s => s.addEventListener('change', aplicar));
        bar.querySelector('[data-limpiar]').addEventListener('click', () => { q.value = ''; sels.forEach(s => s.value = ''); if (d) d.value = ''; if (h) h.value = ''; aplicar(); });

        function exportar(formato) {
            const visibles = filas().filter(r => r.style.display !== 'none');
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
