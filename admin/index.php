<?php
$hoy = date('Y-m-d');
$anioActual = (int)date('Y');
$semanaActual = (int)date('W');
$mesActual = (int)date('n');
$trimActual = (int)ceil($mesActual / 3);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#1e3a5f" />
  <link rel="icon" type="image/png" href="../assets/favicon.png" />
  <title>SVDist :: Administración y Gerencia</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <style>
    :root {
      --primary: #1e3a5f;
      --accent: #0ea5e9;
      --bg: #f4f6f9;
      --card: #ffffff;
      --cream: #fffbeb;
      --border: #cbd5e1;
      --text: #0f172a;
      --muted: #475569;
      --danger: #b91c1c;
      --ok: #15803d;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
      background: var(--bg);
      color: var(--text);
    }
    header {
      background: var(--primary);
      color: #fff;
      padding: 10px 14px;
      position: sticky;
      top: 0;
      z-index: 20;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 8px;
    }
    .brand-box { display: flex; align-items: center; gap: 8px; min-width: 0; }
    .brand-logo-wrap {
      background: #fff;
      padding: 3px 7px;
      border-radius: 7px;
      display: flex;
      align-items: center;
      flex-shrink: 0;
    }
    .brand-logo-wrap img { height: 26px; width: auto; display: block; }
    header h1 { font-size: .96rem; margin: 0; white-space: nowrap; }
    .btn-back {
      background: rgba(255,255,255,.16);
      color: #fff;
      text-decoration: none;
      padding: 5px 10px;
      border-radius: 999px;
      font-size: .78rem;
      font-weight: 600;
      white-space: nowrap;
    }
    .tabs-bar {
      display: flex;
      gap: 6px;
      padding: 8px 12px;
      background: #e2e8f0;
      position: sticky;
      top: 46px;
      z-index: 19;
    }
    .tab-btn {
      flex: 1;
      border: 1px solid #94a3b8;
      background: #fff;
      color: var(--text);
      padding: 8px 10px;
      border-radius: 8px;
      font-size: .86rem;
      font-weight: 700;
      cursor: pointer;
      text-align: center;
    }
    .tab-btn.active {
      background: var(--primary);
      color: #fff;
      border-color: var(--primary);
    }
    .container { max-width: 1240px; margin: 0 auto; padding: 10px; }
    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 12px;
      margin-bottom: 10px;
    }
    .card h2 {
      margin: 0 0 10px;
      font-size: .96rem;
      color: var(--primary);
      border-bottom: 1px solid #e2e8f0;
      padding-bottom: 5px;
    }
    .panel { display: none; }
    .panel.active { display: block; }

    /* Tablas responsivas */
    .table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    table { width: 100%; border-collapse: collapse; font-size: .83rem; min-width: 580px; }
    th, td { border-bottom: 1px solid #e2e8f0; padding: 8px 6px; text-align: left; white-space: nowrap; }
    th { background: #f8fafc; color: var(--primary); font-weight: 700; }
    td.num, th.num { text-align: right; }
    .neg { color: var(--danger); font-weight: 700; }
    .pos { color: var(--ok); font-weight: 700; }

    /* Botones */
    .btn {
      border: none;
      border-radius: 7px;
      padding: 7px 10px;
      font-size: .82rem;
      font-weight: 600;
      cursor: pointer;
    }
    .btn-del { background: #fee2e2; color: var(--danger); font-weight: 800; }
    .btn-edit { background: #e0f2fe; color: #0369a1; }
    .btn-save { background: var(--ok); color: #fff; padding: 9px 14px; font-size: .9rem; }
    .btn-cancel { background: #e2e8f0; color: var(--text); padding: 9px 12px; }

    /* Formulario compacto de sustento (sin labels repetitivos) */
    .sustento-editor {
      border: 1px solid #93c5fd;
      background: #f8fafc;
      border-radius: 9px;
      padding: 10px;
      margin-bottom: 12px;
      display: none;
    }
    .sustento-editor.open { display: block; }
    .sustento-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 8px;
      font-size: .88rem;
      font-weight: 700;
      color: var(--primary);
    }
    .sustento-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 7px;
    }
    @media (min-width: 760px) {
      .sustento-grid { grid-template-columns: repeat(5, 1fr); }
    }
    input, select {
      width: 100%;
      padding: 8px 9px;
      border: 1px solid var(--border);
      border-radius: 7px;
      font-size: .88rem;
    }
    input.manual { background: var(--cream); border-color: #eab308; font-weight: 600; }

    /* Controles de Proyección */
    .periodo-bar {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 6px;
      margin-bottom: 10px;
    }
    .per-btn {
      border: 1px solid #cbd5e1;
      background: #f8fafc;
      padding: 8px 6px;
      border-radius: 8px;
      font-weight: 700;
      font-size: .82rem;
      cursor: pointer;
      color: var(--text);
    }
    .per-btn.active {
      background: #0ea5e9;
      color: #fff;
      border-color: #0284c7;
    }
    .subfiltro-box {
      display: flex;
      gap: 8px;
      align-items: center;
      margin-bottom: 10px;
      flex-wrap: wrap;
    }
    .subfiltro-box select, .subfiltro-box input { max-width: 210px; }
    .kpi-strip {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 6px;
      margin-bottom: 10px;
    }
    @media (min-width: 720px) {
      .kpi-strip { grid-template-columns: repeat(5, 1fr); }
    }
    .kpi-box {
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 7px 9px;
      background: #f8fafc;
    }
    .kpi-box span { display: block; font-size: .72rem; color: var(--muted); font-weight: 600; }
    .kpi-box strong { font-size: .95rem; }
    .chart-wrap {
      position: relative;
      height: 310px;
      width: 100%;
    }
    @media (min-width: 760px) {
      .chart-wrap { height: 390px; }
    }
    .alert { padding: 9px 11px; border-radius: 8px; margin-bottom: 10px; font-size: .86rem; }
    .alert-ok { background: #dcfce7; color: #14532d; border: 1px solid #86efac; }
    .alert-err { background: #fee2e2; color: #7f1d1d; border: 1px solid #fca5a5; }
  </style>
</head>
<body>
  <header>
    <div class="brand-box">
      <div class="brand-logo-wrap">
        <img src="../assets/logo-svdist.jpg" alt="SVDist" />
      </div>
      <h1>Admin :: Control Gerencial</h1>
    </div>
    <a href="../index.php" class="btn-back">← Ruta</a>
  </header>

  <nav class="tabs-bar">
    <button type="button" class="tab-btn active" data-tab="historial">Historial</button>
    <button type="button" class="tab-btn" data-tab="sustentos">Sustentos</button>
    <button type="button" class="tab-btn" data-tab="proyeccion">Proyección</button>
  </nav>

  <main class="container">
    <div id="msgAdmin"></div>

    <!-- PESTAÑA 1: HISTORIAL -->
    <section class="card panel active" id="panel-historial">
      <h2>Liquidaciones Guardadas</h2>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Número</th>
              <th>Fecha</th>
              <th>Ruta</th>
              <th class="num">Venta Neta</th>
              <th class="num">Diferencia</th>
              <th>PDF</th>
              <th></th>
            </tr>
          </thead>
          <tbody id="tbodyAdminHist"></tbody>
        </table>
      </div>
    </section>

    <!-- PESTAÑA 2: SUSTENTOS -->
    <section class="card panel" id="panel-sustentos">
      <h2>Sustentos de Compra, Depósitos y Margen</h2>

      <!-- Editor desplegable al tocar una fila -->
      <div class="sustento-editor" id="editorSustento">
        <div class="sustento-head">
          <span id="edTitulo">Editar Sustento</span>
          <span id="edResumenMgn"></span>
        </div>
        <input type="hidden" id="edLiqId" />
        <div class="sustento-grid">
          <input type="text" id="edFact" class="manual" aria-label="N° Factura Compra" placeholder="N° Factura Compra" />
          <input type="number" step="0.01" id="edCompra" class="manual" aria-label="Valor Compra" placeholder="Valor Compra ($)" />
          <input type="number" step="0.01" id="edDepCompra" class="manual" aria-label="Depósitos a Compra" placeholder="Depósitos Compra ($)" />
          <input type="number" step="0.01" id="edGastosAdmin" class="manual" aria-label="Otros Gastos" placeholder="Otros Gastos ($)" />
          <input type="text" id="edObs" class="manual" aria-label="Observación" placeholder="Nota / Proveedor" />
        </div>
        <div style="display:flex; gap:8px; margin-top:8px; justify-content:flex-end;">
          <button type="button" class="btn btn-cancel" onclick="cerrarEditorSustento()">Cancelar</button>
          <button type="button" class="btn btn-save" onclick="guardarSustento()">Guardar Sustento</button>
        </div>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Número</th>
              <th>Fecha</th>
              <th>Ruta</th>
              <th>Fact#</th>
              <th class="num">ValCompra</th>
              <th class="num">ValVenta</th>
              <th class="num">M.Bruto</th>
              <th class="num">Gastos</th>
              <th class="num">UtlBruta</th>
              <th class="num">Dep.Compra</th>
              <th></th>
            </tr>
          </thead>
          <tbody id="tbodySustentos"></tbody>
        </table>
      </div>
    </section>

    <!-- PESTAÑA 3: PROYECCIÓN -->
    <section class="card panel" id="panel-proyeccion">
      <h2>Evolución Financiera</h2>

      <div class="periodo-bar">
        <button type="button" class="per-btn" data-per="hoy">Hoy</button>
        <button type="button" class="per-btn" data-per="semana">Semana</button>
        <button type="button" class="per-btn active" data-per="mes">Mes</button>
        <button type="button" class="per-btn" data-per="trimestre">Trimestre</button>
      </div>

      <div class="subfiltro-box" id="subfiltroBox"></div>

      <div class="kpi-strip">
        <div class="kpi-box"><span style="color:#dc2626;">Costos</span><strong id="kpiCostos">$0.00</strong></div>
        <div class="kpi-box"><span style="color:#0284c7;">Ventas</span><strong id="kpiVentas">$0.00</strong></div>
        <div class="kpi-box"><span style="color:#7e22ce;">Gastos</span><strong id="kpiGastos">$0.00</strong></div>
        <div class="kpi-box"><span style="color:#15803d;">Depósitos</span><strong id="kpiDepositos">$0.00</strong></div>
        <div class="kpi-box"><span style="color:#64748b;">Pagos Prov.</span><strong id="kpiPagos">$0.00</strong></div>
      </div>

      <div class="chart-wrap">
        <canvas id="chartProyeccion"></canvas>
      </div>
    </section>
  </main>

  <script>
    const fmt = v => (Number(v) || 0).toLocaleString('es-EC', { style: 'currency', currency: 'USD' });
    const num = v => parseFloat(v) || 0;

    let cacheRows = [];
    let periodoActual = 'mes';
    let chartInstance = null;

    const HOY = '<?= $hoy ?>';
    const ANIO_ACTUAL = <?= $anioActual ?>;
    const SEMANA_ACTUAL = <?= $semanaActual ?>;
    const MES_ACTUAL = <?= $mesActual ?>;
    const TRIM_ACTUAL = <?= $trimActual ?>;

    // Navegación pestañas
    document.querySelectorAll('.tab-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('panel-' + btn.dataset.tab).classList.add('active');
        if (btn.dataset.tab === 'proyeccion') cargarProyeccion();
      });
    });

    function mostrarMsg(texto, ok = true) {
      const box = document.getElementById('msgAdmin');
      box.innerHTML = `<div class="alert ${ok ? 'alert-ok' : 'alert-err'}">${texto}</div>`;
      setTimeout(() => { box.innerHTML = ''; }, 4000);
    }

    // Cargar datos maestros para Historial y Sustentos
    async function cargarDatos() {
      const res = await fetch('api.php?action=listar');
      const data = await res.json();
      if (!data.ok) return;
      cacheRows = data.rows;
      renderHistorial();
      renderSustentos();
    }

    function renderHistorial() {
      const tb = document.getElementById('tbodyAdminHist');
      if (!cacheRows.length) {
        tb.innerHTML = '<tr><td colspan="7">No existen liquidaciones registradas.</td></tr>';
        return;
      }
      tb.innerHTML = cacheRows.map(r => `
        <tr>
          <td><strong>${r.numero_liquidacion}</strong></td>
          <td>${r.fecha}</td>
          <td>${r.ruta_camion}</td>
          <td class="num">${fmt(r.venta_neta)}</td>
          <td class="num ${Number(r.diferencia_caja) < 0 ? 'neg' : ''}">${fmt(r.diferencia_caja)}</td>
          <td><a href="../pdf/generar.php?numero=${encodeURIComponent(r.numero_liquidacion)}" target="_blank">PDF</a></td>
          <td><button type="button" class="btn btn-del" title="Eliminar liquidación" onclick="eliminarLiq(${r.id}, '${r.numero_liquidacion}')">✕</button></td>
        </tr>
      `).join('');
    }

    async function eliminarLiq(id, numero) {
      if (!confirm(`¿Eliminar permanentemente la liquidación ${numero}?`)) return;
      const res = await fetch('api.php?action=eliminar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
      });
      const data = await res.json();
      if (data.ok) {
        mostrarMsg(`Liquidación ${numero} eliminada.`);
        await cargarDatos();
      } else {
        mostrarMsg(data.error || 'No se pudo eliminar.', false);
      }
    }

    function renderSustentos() {
      const tb = document.getElementById('tbodySustentos');
      if (!cacheRows.length) {
        tb.innerHTML = '<tr><td colspan="11">Sin registros.</td></tr>';
        return;
      }
      tb.innerHTML = cacheRows.map(r => {
        const valCompra = num(r.valor_compra);
        const valVenta  = num(r.venta_neta);
        const mBruto    = valVenta - valCompra;
        const gastosTot = num(r.gastos_ruta) + num(r.gastos_admin);
        const utlBruta  = mBruto - gastosTot;

        return `
          <tr>
            <td><strong>${r.numero_liquidacion}</strong></td>
            <td>${r.fecha}</td>
            <td>${r.ruta_camion}</td>
            <td>${r.num_factura_compra || '-'}</td>
            <td class="num">${fmt(valCompra)}</td>
            <td class="num">${fmt(valVenta)}</td>
            <td class="num ${mBruto < 0 ? 'neg' : 'pos'}">${fmt(mBruto)}</td>
            <td class="num neg">-${fmt(gastosTot)}</td>
            <td class="num ${utlBruta < 0 ? 'neg' : 'pos'}">${fmt(utlBruta)}</td>
            <td class="num">${fmt(r.depositos_compra)}</td>
            <td><button type="button" class="btn btn-edit" onclick="abrirEditorSustento(${r.id})">Editar</button></td>
          </tr>
        `;
      }).join('');
    }

    function abrirEditorSustento(id) {
      const r = cacheRows.find(x => Number(x.id) === Number(id));
      if (!r) return;
      document.getElementById('edLiqId').value = r.id;
      document.getElementById('edTitulo').textContent = `${r.numero_liquidacion} (${r.ruta_camion})`;
      document.getElementById('edResumenMgn').textContent = `Venta: ${fmt(r.venta_neta)}`;
      document.getElementById('edFact').value = r.num_factura_compra || '';
      document.getElementById('edCompra').value = num(r.valor_compra) || '';
      document.getElementById('edDepCompra').value = num(r.depositos_compra) || '';
      document.getElementById('edGastosAdmin').value = num(r.gastos_admin) || '';
      document.getElementById('edObs').value = r.observacion || '';

      const ed = document.getElementById('editorSustento');
      ed.classList.add('open');
      ed.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function cerrarEditorSustento() {
      document.getElementById('editorSustento').classList.remove('open');
    }

    async function guardarSustento() {
      const payload = {
        liquidacion_id: document.getElementById('edLiqId').value,
        num_factura_compra: document.getElementById('edFact').value,
        valor_compra: document.getElementById('edCompra').value,
        depositos_compra: document.getElementById('edDepCompra').value,
        gastos_admin: document.getElementById('edGastosAdmin').value,
        observacion: document.getElementById('edObs').value
      };

      const res = await fetch('api.php?action=guardar_sustento', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      if (data.ok) {
        cerrarEditorSustento();
        mostrarMsg('Sustento actualizado correctamente.');
        await cargarDatos();
      } else {
        mostrarMsg(data.error || 'Error al guardar sustento.', false);
      }
    }

    // --- PROYECCIÓN GRÁFICA ---
    document.querySelectorAll('.per-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.per-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        periodoActual = btn.dataset.per;
        renderSubfiltros();
        cargarProyeccion();
      });
    });

    function renderSubfiltros() {
      const box = document.getElementById('subfiltroBox');
      if (periodoActual === 'hoy') {
        box.innerHTML = `<input type="date" id="filtroRef" class="manual" value="${HOY}" onchange="cargarProyeccion()" />`;
      } else if (periodoActual === 'semana') {
        let opts = '';
        for (let w = 1; w <= 53; w++) {
          opts += `<option value="${w}" ${w === SEMANA_ACTUAL ? 'selected' : ''}>Semana ${w}</option>`;
        }
        box.innerHTML = `<select id="filtroRef" class="manual" onchange="cargarProyeccion()">${opts}</select>`;
      } else if (periodoActual === 'mes') {
        const meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
        const opts = meses.map((m, idx) => `<option value="${idx + 1}" ${(idx + 1) === MES_ACTUAL ? 'selected' : ''}>${m}</option>`).join('');
        box.innerHTML = `<select id="filtroRef" class="manual" onchange="cargarProyeccion()">${opts}</select>`;
      } else if (periodoActual === 'trimestre') {
        const trimes = ['1er Trimestre (Ene-Mar)', '2do Trimestre (Abr-Jun)', '3er Trimestre (Jul-Sep)', '4to Trimestre (Oct-Dic)'];
        const opts = trimes.map((t, idx) => `<option value="${idx + 1}" ${(idx + 1) === TRIM_ACTUAL ? 'selected' : ''}>${t}</option>`).join('');
        box.innerHTML = `<select id="filtroRef" class="manual" onchange="cargarProyeccion()">${opts}</select>`;
      }
    }

    async function cargarProyeccion() {
      const refEl = document.getElementById('filtroRef');
      const refVal = refEl ? refEl.value : '';
      const url = `api.php?action=proyeccion&periodo=${encodeURIComponent(periodoActual)}&ref=${encodeURIComponent(refVal)}&anio=${ANIO_ACTUAL}`;
      const res = await fetch(url);
      const data = await res.json();
      if (!data.ok) return;

      const rows = data.series;
      const labels    = rows.map(r => r.fecha.slice(5)); // MM-DD
      const costos    = rows.map(r => num(r.costos));
      const ventas    = rows.map(r => num(r.ventas));
      const gastos    = rows.map(r => num(r.gastos));
      const depositos = rows.map(r => num(r.depositos));
      const pagos     = rows.map(r => num(r.pagos));

      const sum = arr => arr.reduce((a, b) => a + b, 0);
      document.getElementById('kpiCostos').textContent    = fmt(sum(costos));
      document.getElementById('kpiVentas').textContent    = fmt(sum(ventas));
      document.getElementById('kpiGastos').textContent    = fmt(sum(gastos));
      document.getElementById('kpiDepositos').textContent = fmt(sum(depositos));
      document.getElementById('kpiPagos').textContent     = fmt(sum(pagos));

      const ctx = document.getElementById('chartProyeccion').getContext('2d');
      if (chartInstance) chartInstance.destroy();

      chartInstance = new Chart(ctx, {
        type: 'line',
        data: {
          labels,
          datasets: [
            { label: 'Costos',    data: costos,    borderColor: '#dc2626', backgroundColor: '#dc2626', tension: 0.25, borderWidth: 2.5 },
            { label: 'Ventas',    data: ventas,    borderColor: '#0284c7', backgroundColor: '#0284c7', tension: 0.25, borderWidth: 2.5 },
            { label: 'Gastos',    data: gastos,    borderColor: '#7e22ce', backgroundColor: '#7e22ce', tension: 0.25, borderWidth: 2.5 },
            { label: 'Depósitos', data: depositos, borderColor: '#16a34a', backgroundColor: '#16a34a', tension: 0.25, borderWidth: 2.5 },
            { label: 'Pagos',     data: pagos,     borderColor: '#94a3b8', backgroundColor: '#94a3b8', tension: 0.25, borderWidth: 2.5 }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          interaction: { mode: 'index', intersect: false },
          plugins: {
            legend: { position: 'top', labels: { boxWidth: 14, font: { size: 11 } } },
            tooltip: {
              callbacks: {
                label: ctx => `${ctx.dataset.label}: ${fmt(ctx.parsed.y)}`
              }
            }
          },
          scales: {
            x: { title: { display: true, text: 'Días' } },
            y: {
              beginAtZero: true,
              title: { display: true, text: 'Dólares ($)' },
              ticks: { callback: val => '$' + val }
            }
          }
        }
      });
    }

    renderSubfiltros();
    cargarDatos();
  </script>
</body>
</html>