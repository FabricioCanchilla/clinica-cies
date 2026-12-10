{{-- Gráficos con Chart.js y la paleta institucional CIES. Se incluye una sola vez por página.
     Las tortas se dibujan como dona plana con CIES.torta3d (sin dependencias). Solo presentación: los datos llegan igual que antes. --}}
@once
@push('head')
<style>
    .graficos { display: grid; grid-template-columns: repeat(auto-fit, minmax(440px, 1fr)); gap: 20px; margin-bottom: 26px; }
    .graficos .card h2 { font-size: 16px; margin-bottom: 4px; }
    .graficos .card .nota { color: var(--suave); font-size: 12.5px; margin-bottom: 14px; }
    .lienzo { position: relative; height: 300px; }
    .lienzo.alto { height: 390px; }
    .lienzo.bajo { height: 240px; }
    .ancho-total { grid-column: 1 / -1; }

    /* Indicadores */
    .kpis { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 26px; }
    @media (min-width: 1700px) { .kpis { grid-template-columns: repeat(6, minmax(0, 1fr)); } }
    @media (max-width: 900px) { .kpis { grid-template-columns: 1fr 1fr; } }
    .kpi { position: relative; background: #fff; border: 1px solid var(--borde); border-radius: 16px; padding: 20px; box-shadow: var(--sombra); overflow: hidden; }
    .kpi::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 3px; background: var(--cies); }
    .kpi:nth-child(even)::before { background: var(--naranja); }
    .kpi i.ico { position: absolute; top: 18px; right: 18px; float: none; width: 40px; height: 40px; border-radius: 11px; display: grid; place-items: center; font-size: 17px;
                 background: var(--cies-bg); color: var(--cies-dark); }
    .kpi:nth-child(even) i.ico { background: var(--naranja-bg); color: var(--naranja-dark); }
    .kpi .v { font-size: 27px; font-weight: 800; color: var(--titulo); line-height: 1.1; letter-spacing: -.02em; }
    .kpi .t { font-size: 13.5px; color: var(--suave); margin-top: 4px; }
    .kpi:has(i.ico) .v, .kpi:has(i.ico) .t { padding-right: 50px; }
    .kpi .d { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; margin-top: 8px; font-weight: 600; line-height: 1.35; }
    .kpi .d.sube { color: #25603d; background: #eaf5ee; padding: 3px 8px; border-radius: 7px; }
    .kpi .d.baja { color: #b42323; background: #fdeeee; padding: 3px 8px; border-radius: 7px; }
    .kpi .v.mediano { font-size: 21px; } .kpi .v.chico { font-size: 18px; }

    /* Bloques del dashboard */
    .ganadoras { display: grid; grid-template-columns: repeat(auto-fit, minmax(80px, 1fr)); margin-top: 16px; border: 1px solid var(--borde); border-radius: 12px; overflow: hidden; }
    .ganadora { text-align: center; padding: 10px 6px; border-left: 1px solid var(--borde); }
    .ganadora:first-child { border-left: 0; }
    .ganadora:nth-child(even) { background: #fafcfb; }
    .ganadora .mes { font-size: 11px; font-weight: 800; letter-spacing: .06em; color: var(--cies-dark); text-transform: uppercase; }
    .ganadora strong { display: block; font-size: 12px; margin-top: 4px; color: var(--titulo); line-height: 1.3; }
    .ganadora small { font-size: 11px; color: var(--suave); }
    .registros { display: grid; grid-template-columns: 1fr 1fr; border: 1px solid var(--borde); border-radius: 12px; overflow: hidden; }
    .registro { display: flex; align-items: center; gap: 12px; padding: 14px; border-bottom: 1px solid var(--borde); }
    .registro:nth-child(odd) { border-right: 1px solid var(--borde); }
    .registro:nth-last-child(-n+2) { border-bottom: 0; }
    .registro i { width: 36px; height: 36px; border-radius: 10px; display: grid; place-items: center; background: var(--cies-bg); color: var(--cies-dark); font-size: 15px; }
    .registro:nth-child(4n+2) i, .registro:nth-child(4n+3) i { background: var(--naranja-bg); color: var(--naranja-dark); }
    .registro b { display: block; font-size: 18px; font-weight: 800; color: var(--titulo); }
    .registro span { font-size: 12.5px; color: var(--suave); }
    .nota-cama { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 12px; }
    .nota-cama span { font-size: 12.5px; padding: 6px 10px; border-radius: 8px; background: #fbf6e8; color: #7a5a12; font-weight: 600; }

    /* Podio y barras de avance en tablas */
    .rango { display: inline-grid; place-items: center; width: 28px; height: 28px; border-radius: 50%; font-weight: 800; font-size: 13px; background: #f3f6f4; color: var(--suave); }
    .rango.r1 { background: var(--naranja); color: #fff; } .rango.r2 { background: var(--cies-dark); color: #fff; } .rango.r3 { background: #c9a04f; color: #fff; }
    .avance { display: flex; align-items: center; gap: 10px; min-width: 150px; }
    .avance strong { min-width: 34px; font-size: 15px; color: var(--titulo); }
    .avance .barra { flex: 1; height: 6px; border-radius: 99px; background: #eef2ef; overflow: hidden; min-width: 70px; }
    .avance .barra span { display: block; height: 100%; border-radius: 99px; background: var(--cies); }
    tbody tr:first-child .avance .barra span { background: var(--naranja); }
    .avance.derecha { justify-content: flex-end; } .avance.derecha .barra { flex: 0 0 140px; } .avance.derecha strong { text-align: right; }

    .filtro-reporte { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; background: #fff; border: 1px solid var(--borde);
                      border-radius: 14px; padding: 14px 16px; margin-bottom: 22px; }
    .filtro-reporte label { display: block; font-size: 11px; font-weight: 700; color: var(--suave); text-transform: uppercase; letter-spacing: .04em; margin-bottom: 4px; }
    .filtro-reporte select, .filtro-reporte input { padding: 8px 10px; border: 1.5px solid var(--borde-input); border-radius: 9px; font: inherit; font-size: 14px; background: #fff; }
    .filtro-reporte .grupo-rango { display: none; gap: 10px; }
    .filtro-reporte.rango .grupo-rango { display: flex; }
    .filtro-reporte.rango .grupo-fecha { display: none; }
    .rango-actual { font-size: 13px; color: var(--cies-dark); font-weight: 600; margin: -10px 0 18px; }
    .podio td:first-child { width: 44px; }
    .barra-mini { height: 8px; border-radius: 99px; background: var(--cies-bg); overflow: hidden; min-width: 80px; }
    .barra-mini span { display: block; height: 100%; background: var(--cies); border-radius: 99px; }

    /* Tortas 3D */
    .torta3d-caja { display: flex !important; align-items: center; gap: 14px; position: relative; }
    .torta3d-caja canvas { flex: 1; min-width: 0; height: 100% !important; width: 100% !important; display: block; }
    .torta3d-leyenda { list-style: none; margin: 0; padding: 0; flex: 0 0 auto; min-width: 150px; max-width: 44%; display: flex; flex-direction: column; gap: 4px; }
    .torta3d-leyenda li { display: grid; grid-template-columns: 12px 1fr auto auto; align-items: center; gap: 8px; padding: 6px 9px; border-radius: 8px; font-size: 13px; color: #3E4A44; cursor: default; transition: background .15s; }
    .torta3d-leyenda li:hover, .torta3d-leyenda li.on { background: #F1F7F3; }
    .torta3d-leyenda li.cero { opacity: .5; }
    .torta3d-leyenda .pt { width: 12px; height: 12px; border-radius: 50%; }
    .torta3d-leyenda b { font-weight: 700; color: #1F2A24; }
    .torta3d-leyenda small { color: #8A948F; font-size: 11.5px; min-width: 40px; text-align: right; }
    .torta3d-tip { position: absolute; pointer-events: none; opacity: 0; transition: opacity .12s; background: #1F2A24; color: #fff; font-size: 12.5px; padding: 7px 10px; border-radius: 8px; white-space: nowrap; box-shadow: 0 8px 20px rgba(0,0,0,.2); z-index: 5; }
    .torta3d-tip .pt { display: inline-block; width: 9px; height: 9px; border-radius: 3px; margin-right: 6px; }
    .torta3d-caja.vertical { flex-direction: column; gap: 6px; }
    .torta3d-caja.vertical canvas { height: auto !important; flex: 1 1 0; min-height: 0; }
    .torta3d-caja.vertical .torta3d-leyenda { flex-direction: row; flex-wrap: wrap; justify-content: center; max-width: none; min-width: 0; gap: 2px 6px; }
    .torta3d-caja.vertical .torta3d-leyenda li { grid-template-columns: 10px auto auto auto; padding: 3px 7px; font-size: 12px; }
    @media (max-width: 700px) { .torta3d-caja { flex-direction: column; } .torta3d-leyenda { max-width: none; width: 100%; } }
    .lienzo .torta3d-leyenda { max-height: 100%; overflow-y: auto; padding-right: 4px; }

    @media print {
        aside, header, .filtro-reporte, .no-imprimir { display: none !important; }
        .contenido { margin-left: 0 !important; }
        main { padding: 0 !important; max-width: none !important; }
        .graficos { grid-template-columns: 1fr 1fr; }
        .card { break-inside: avoid; box-shadow: none; }
        body { background: #fff; }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    /* Dona CIES: anillo plano con el total al centro, leyenda y tooltip.
       Uso: CIES.torta3d(canvas, etiquetas, valores, { colores: [...] }). Solo dibujo, sin dependencias. */
    (function () {
        window.CIES = window.CIES || {};

        const hexRgb = h => { h = h.replace('#', ''); if (h.length === 3) h = h.split('').map(c => c + c).join(''); const n = parseInt(h, 16); return [n >> 16 & 255, n >> 8 & 255, n & 255]; };
        const mezcla = (hex, con, t) => { const a = hexRgb(hex), b = con === 'b' ? [255, 255, 255] : [0, 0, 0]; return 'rgb(' + a.map((v, i) => Math.round(v + (b[i] - v) * t)).join(',') + ')'; };

        CIES.torta3d = function (canvas, etiquetas, valores, op = {}) {
            if (!canvas) return;
            let colores = op.colores || CIES.colores;
            // Muchas porciones: se muestran las principales y el resto se agrupa en «Otras» (mismo total)
            const maximo = op.maximo || 8;
            let detalleOtras = [];
            if (etiquetas.length > maximo) {
                const pares = etiquetas.map((e, i) => [e, +valores[i] || 0, colores[i % colores.length]]).sort((a, b) => b[1] - a[1]);
                const top = pares.slice(0, maximo - 1), resto = pares.slice(maximo - 1);
                detalleOtras = resto.filter(r => r[1] > 0).map(r => r[0] + ' (' + r[1] + ')');
                etiquetas = top.map(p => p[0]).concat('Otras (' + resto.length + ')');
                valores = top.map(p => p[1]).concat(resto.reduce((a, r) => a + r[1], 0));
                colores = top.map(p => p[2]).concat('#A7B1AC');
            }
            const caja = canvas.parentElement;
            caja.classList.add('torta3d-caja');
            const ajustar = () => caja.classList.toggle('vertical', caja.clientWidth < 420);
            ajustar();
            const total = valores.reduce((a, b) => a + (+b || 0), 0);

            // Leyenda (HTML) a la derecha
            const leyenda = document.createElement('ul');
            leyenda.className = 'torta3d-leyenda';
            etiquetas.forEach((e, i) => {
                const v = +valores[i] || 0;
                const li = document.createElement('li');
                li.dataset.i = i;
                li.innerHTML = '<span class="pt" style="background:' + colores[i % colores.length] + '"></span><span class="nom"></span><b>' + v.toLocaleString('es-BO') + '</b><small>' + (total ? Math.round(v * 1000 / total) / 10 : 0) + ' %</small>';
                li.querySelector('.nom').textContent = e;
                if (!v) li.classList.add('cero');
                leyenda.appendChild(li);
            });
            caja.appendChild(leyenda);
            const tip = document.createElement('div');
            tip.className = 'torta3d-tip';
            caja.appendChild(tip);

            let activo = -1, progreso = 0, geo = null;

            function porciones() {
                let a = -Math.PI / 2;
                return valores.map((v, i) => {
                    v = +v || 0;
                    const ang = total ? v / total * Math.PI * 2 * progreso : 0;
                    const p = { i, v, a0: a, a1: a + ang, mid: a + ang / 2 };
                    a += ang;
                    return p;
                });
            }

            function dibujar() {
                const dpr = window.devicePixelRatio || 1;
                const w = canvas.clientWidth, h = canvas.clientHeight;
                if (!w || !h) return;
                canvas.width = w * dpr; canvas.height = h * dpr;
                const ctx = canvas.getContext('2d');
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                ctx.clearRect(0, 0, w, h);

                if (!total) {
                    ctx.fillStyle = '#8A948F'; ctx.font = '500 14px Inter, system-ui, sans-serif'; ctx.textAlign = 'center';
                    ctx.fillText('Sin datos en este periodo', w / 2, h / 2); return;
                }
                // Dona plana: anillo con separaciones finas, total al centro
                const r = Math.min(w, h) * 0.43, ri = r * 0.62, cx = w / 2, cy = h / 2;
                geo = { cx, cy, r, ri };

                // Pista de fondo
                ctx.beginPath(); ctx.arc(cx, cy, r, 0, Math.PI * 2); ctx.arc(cx, cy, ri, Math.PI * 2, 0, true); ctx.closePath();
                ctx.fillStyle = '#F1F4F2'; ctx.fill();

                porciones().filter(p => p.v > 0).forEach(p => {
                    const col = colores[p.i % colores.length];
                    const ro = p.i === activo ? r + Math.max(4, r * 0.05) : r;
                    ctx.beginPath();
                    ctx.arc(cx, cy, ro, p.a0, p.a1);
                    ctx.arc(cx, cy, ri, p.a1, p.a0, true);
                    ctx.closePath();
                    ctx.fillStyle = activo >= 0 && p.i !== activo ? mezcla(col, 'b', 0.35) : col;
                    ctx.fill();
                    ctx.lineWidth = 2; ctx.strokeStyle = '#ffffff'; ctx.stroke();
                    const pct = p.v / total;
                    if (pct >= 0.07 && progreso === 1) {
                        const rm = (ro + ri) / 2, tx = cx + Math.cos(p.mid) * rm, ty = cy + Math.sin(p.mid) * rm;
                        ctx.font = '700 ' + Math.max(10, Math.round(r * 0.085)) + 'px Inter, system-ui, sans-serif';
                        ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillStyle = '#ffffff';
                        ctx.fillText(Math.round(pct * 100) + '%', tx, ty);
                    }
                });

                // Centro: total (o la porción señalada)
                const v = activo >= 0 ? (+valores[activo] || 0) : total;
                ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                ctx.fillStyle = '#1F2A24'; ctx.font = '800 ' + Math.max(16, Math.round(r * 0.22)) + 'px Inter, system-ui, sans-serif';
                ctx.fillText(v.toLocaleString('es-BO'), cx, cy - r * 0.06);
                ctx.fillStyle = '#6B7771'; ctx.font = '600 ' + Math.max(10, Math.round(r * 0.085)) + 'px Inter, system-ui, sans-serif';
                const sub = activo >= 0 ? String(etiquetas[activo]) : 'Total';
                ctx.fillText(sub.length > 18 ? sub.slice(0, 17) + '…' : sub, cx, cy + r * 0.16);
            }

            function porcionEn(mx, my) {
                if (!geo) return -1;
                const dx = mx - geo.cx, dy = my - geo.cy, d = Math.sqrt(dx * dx + dy * dy);
                if (d < geo.ri || d > geo.r * 1.08) return -1;
                for (const p of porciones()) {
                    if (!p.v) continue;
                    let a = Math.atan2(dy, dx);
                    while (a < p.a0) a += Math.PI * 2;
                    while (a > p.a0 + Math.PI * 2) a -= Math.PI * 2;
                    if (a <= p.a1) return p.i;
                }
                return -1;
            }

            function marcar(i, x, y) {
                if (i !== activo) { activo = i; dibujar(); }
                leyenda.querySelectorAll('li').forEach(li => li.classList.toggle('on', +li.dataset.i === i));
                if (i < 0 || x === undefined) { tip.style.opacity = 0; return; }
                const v = +valores[i] || 0;
                tip.innerHTML = '<span class="pt" style="background:' + colores[i % colores.length] + '"></span><span></span> <b>' + v.toLocaleString('es-BO') + '</b> (' + Math.round(v * 1000 / total) / 10 + ' %)';
                tip.children[1].textContent = etiquetas[i];
                if (detalleOtras.length && i === etiquetas.length - 1) { const d = document.createElement('div'); d.style.cssText = 'margin-top:4px;opacity:.85;font-size:11.5px;white-space:normal;max-width:240px'; d.textContent = detalleOtras.join(', '); tip.appendChild(d); }
                tip.style.left = (canvas.offsetLeft + x + 14) + 'px'; tip.style.top = (canvas.offsetTop + y - 10) + 'px'; tip.style.opacity = 1;
            }

            canvas.addEventListener('mousemove', e => { const r = canvas.getBoundingClientRect(); const x = e.clientX - r.left, y = e.clientY - r.top; marcar(porcionEn(x, y), x, y); canvas.style.cursor = activo >= 0 ? 'pointer' : 'default'; });
            canvas.addEventListener('mouseleave', () => marcar(-1));
            leyenda.addEventListener('mouseover', e => { const li = e.target.closest('li'); if (li) marcar(+li.dataset.i); });
            leyenda.addEventListener('mouseleave', () => marcar(-1));

            // Animación de entrada
            const t0 = performance.now(), dur = 900;
            const paso = t => { const k = Math.min(1, (t - t0) / dur); progreso = 1 - Math.pow(1 - k, 3); dibujar(); if (k < 1) requestAnimationFrame(paso); };
            if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) { progreso = 1; dibujar(); } else requestAnimationFrame(paso);
            if (window.ResizeObserver) new ResizeObserver(() => { ajustar(); dibujar(); }).observe(caja);
        };
    })();
</script>
<script>
    window.CIES = window.CIES || {};
    // Paleta CIES: verde y naranja de la clínica con tonos complementarios suaves
    CIES.colores = ['#4C7D5F', '#CC783C', '#86A873', '#E0A93B', '#2F5A40', '#D9895B', '#3F8A7A', '#B9975B',
                    '#7E8F4E', '#A65A2C', '#9CC3A9', '#6C8E7F', '#EDB48A', '#9AA5A0'];
    CIES.bs = v => 'Bs ' + Number(v).toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const ciesAclarar = (hex, t) => {
        if (typeof hex !== 'string' || hex[0] !== '#') return hex;
        const n = parseInt(hex.slice(1), 16);
        return 'rgb(' + [n >> 16 & 255, n >> 8 & 255, n & 255].map(v => Math.round(v + (255 - v) * t)).join(',') + ')';
    };

    if (window.Chart) {
        Chart.defaults.font.family = "'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif";
        Chart.defaults.font.size = 12.5;
        Chart.defaults.color = '#55625B';
        Chart.defaults.borderColor = '#EEF2EF';
        Chart.defaults.maintainAspectRatio = false;
        Chart.defaults.plugins.legend.labels.usePointStyle = true;
        Chart.defaults.plugins.legend.labels.pointStyle = 'rectRounded';
        Chart.defaults.plugins.legend.labels.boxWidth = 12;
        Chart.defaults.plugins.legend.labels.padding = 16;
        Object.assign(Chart.defaults.plugins.tooltip, { backgroundColor: '#1F2A24', padding: 10, cornerRadius: 8, boxPadding: 4 });
    }

    /** series: { 'Nombre': [valores...] } */
    CIES.barras = function (id, etiquetas, series, op = {}) {
        const el = document.getElementById(id);
        if (!el || !window.Chart) return;
        const nombres = Object.keys(series);
        const color = (i, j) => Array.isArray(op.colores) && nombres.length === 1 && !op.apilado ? op.colores[j % op.colores.length]
            : op.colores ? (nombres.length > 1 ? op.colores[i % op.colores.length] : op.colores)
            : (nombres.length === 1 && op.multicolor ? CIES.colores[j % 14] : CIES.colores[i % 14]);
        new Chart(el, {
            type: 'bar',
            data: {
                labels: etiquetas,
                datasets: nombres.map((n, i) => ({
                    label: n, data: series[n], borderRadius: op.apilado ? 4 : 8, borderSkipped: false, maxBarThickness: op.apilado ? 56 : 42,
                    backgroundColor: c => {
                        const base = color(i, c.dataIndex), area = c.chart.chartArea;
                        if (!area || op.apilado) return base;
                        const g = op.horizontal ? c.chart.ctx.createLinearGradient(area.left, 0, area.right, 0) : c.chart.ctx.createLinearGradient(0, area.bottom, 0, area.top);
                        g.addColorStop(0, ciesAclarar(base, .18)); g.addColorStop(1, base);
                        return g;
                    },
                    hoverBackgroundColor: c => color(i, c.dataIndex),
                })),
            },
            options: {
                indexAxis: op.horizontal ? 'y' : 'x',
                plugins: {
                    legend: { display: nombres.length > 1 },
                    tooltip: { callbacks: { label: c => ' ' + (nombres.length > 1 ? c.dataset.label + ': ' : '') + (op.moneda ? CIES.bs(c.raw) : c.raw + (op.sufijo || '')) } },
                },
                scales: {
                    x: { stacked: !!op.apilado, grid: { display: !!op.horizontal }, border: { display: false }, ticks: op.horizontal && op.moneda ? { callback: v => CIES.bs(v) } : {} },
                    y: { stacked: !!op.apilado, beginAtZero: true, grid: { display: !op.horizontal }, border: { display: false },
                         ticks: !op.horizontal && op.moneda ? { callback: v => 'Bs ' + Number(v).toLocaleString('es-BO') } : { precision: 0 } },
                },
            },
        });
    };

    // Líneas lisas: curva monótona (sin picos) y sin puntear
    CIES.linea = function (id, etiquetas, series, op = {}) {
        const el = document.getElementById(id);
        if (!el || !window.Chart) return;
        const nombres = Object.keys(series);
        new Chart(el, {
            type: 'line',
            data: {
                labels: etiquetas,
                datasets: nombres.map((n, i) => ({
                    label: n, data: series[n], cubicInterpolationMode: 'monotone', tension: .4,
                    borderColor: CIES.colores[i % 14], borderWidth: i === 0 ? 3 : 2.5,
                    pointRadius: 0, pointHoverRadius: 6, pointBackgroundColor: '#fff', pointBorderWidth: 2.5, pointHitRadius: 12,
                    fill: i === 0 ? 'origin' : false,
                    backgroundColor: c => {
                        const a = c.chart.chartArea;
                        if (!a || i > 0) return i > 0 ? CIES.colores[i % 14] : 'rgba(76,125,95,.12)';
                        const g = c.chart.ctx.createLinearGradient(0, a.top, 0, a.bottom);
                        g.addColorStop(0, 'rgba(76,125,95,.28)'); g.addColorStop(1, 'rgba(76,125,95,.02)');
                        return g;
                    },
                })),
            },
            options: {
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { display: nombres.length > 1, position: 'top', align: 'end' } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 }, border: { display: false } },
                          x: { grid: { display: false }, border: { display: false }, ticks: { maxTicksLimit: 16 } } },
            },
        });
    };

    // Tortas en 3D (misma llamada de siempre)
    CIES.dona = function (id, etiquetas, valores, op = {}) {
        CIES.torta3d(document.getElementById(id), etiquetas, valores, op);
    };
</script>
@endpush
@endonce
