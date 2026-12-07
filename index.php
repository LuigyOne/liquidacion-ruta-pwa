<?php $hoy = date('Y-m-d'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#1e3a5f" />
  <link rel="manifest" href="manifest.json" />
  <link rel="icon" type="image/png" sizes="192x192" href="assets/favicon.png" />
  <link rel="icon" type="image/png" sizes="512x512" href="assets/favicon.png" />
  <link rel="apple-touch-icon" href="assets/favicon.png" />
  <title>SVDist :: Liquidación Diaria de Ruta</title>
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
    header h1 { font-size: 1rem; margin: 0; }
    .badge-num {
      background: rgba(255,255,255,.16);
      padding: 4px 10px;
      border-radius: 999px;
      font-size: .78rem;
      font-weight: 600;
      white-space: nowrap;
    }
    .tabs-bar {
      display: flex;
      overflow-x: auto;
      gap: 6px;
      padding: 8px 12px;
      background: #e2e8f0;
      position: sticky;
      top: 46px;
      z-index: 19;
      scrollbar-width: none;
    }
    .tabs-bar::-webkit-scrollbar { display: none; }
    .tab-btn {
      border: 1px solid #94a3b8;
      background: #fff;
      color: var(--text);
      padding: 7px 11px;
      border-radius: 8px;
      font-size: .83rem;
      font-weight: 600;
      white-space: nowrap;
      cursor: pointer;
    }
    .tab-btn.active {
      background: var(--primary);
      color: #fff;
      border-color: var(--primary);
    }
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 10px;
    }
    .layout-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 12px;
    }
    @media (min-width: 960px) {
      .layout-grid {
        grid-template-columns: 2.4fr 1fr;
        align-items: start;
      }
    }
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
    .inv-subblock {
      border: 1px solid #dbeafe;
      background: #f8fafc;
      border-radius: 9px;
      padding: 8px;
      margin-bottom: 10px;
    }
    .inv-subhead {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 8px;
      margin-bottom: 6px;
      font-weight: 700;
      font-size: .86rem;
      color: var(--primary);
    }
    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 8px;
    }
    @media (min-width: 720px) {
      .form-grid {
        grid-template-columns: repeat(5, 1fr);
      }
    }
    .inline-label {
      display: block;
      font-size: .74rem;
      color: var(--muted);
      margin-bottom: 3px;
      font-weight: 600;
    }
    input, select {
      width: 100%;
      padding: 8px 9px;
      border: 1px solid var(--border);
      border-radius: 7px;
      font-size: .9rem;
    }
    input::placeholder {
      color: #64748b;
      font-weight: 500;
      font-size: .84rem;
    }
    input.manual {
      background: var(--cream);
      border-color: #eab308;
      font-weight: 600;
    }
    input[readonly] {
      background: #e2e8f0;
      border-color: #94a3b8;
      font-weight: 700;
      color: var(--text);
    }
    .calc-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 6px 0;
      border-bottom: 1px dashed #e2e8f0;
      font-size: .88rem;
    }
    .calc-row.total {
      font-weight: 700;
      font-size: .96rem;
      border-bottom: 2px solid var(--primary);
      color: var(--primary);
    }
    .item-card {
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 7px;
      margin-bottom: 6px;
      background: #ffffff;
    }

    /* Grupos 4 al 7: Detalle + Referencia + Valor + Eliminar */
    .item-fields {
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 6px;
      align-items: center;
    }
    .item-fields .col-full {
      grid-column: 1 / -1;
    }
    @media (min-width: 680px) {
      .item-fields {
        grid-template-columns: 2fr 1.5fr 1fr auto;
      }
      .item-fields .col-full {
        grid-column: auto;
      }
    }

    /* Inventario: Descripción + Cant + P.Unit + Total + Eliminar */
    .inv-fields {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr auto;
      gap: 6px;
      align-items: center;
    }
    .inv-fields .col-desc {
      grid-column: 1 / -1;
    }
    @media (min-width: 720px) {
      .inv-fields {
        grid-template-columns: 2.6fr 0.85fr 0.95fr 1.05fr auto;
      }
      .inv-fields .col-desc {
        grid-column: auto;
      }
    }

    /* Devoluciones: Cliente/Motivo + Tipo + Cant + P.Unit + Total + Eliminar */
    .dev-fields {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr auto;
      gap: 6px;
      align-items: center;
    }
    .dev-fields .col-half {
      grid-column: span 2;
    }
    @media (min-width: 820px) {
      .dev-fields {
        grid-template-columns: 1.8fr 1.3fr 0.75fr 0.85fr 0.95fr auto;
      }
      .dev-fields .col-half {
        grid-column: auto;
      }
    }

    .btn {
      border: none;
      border-radius: 7px;
      padding: 8px 11px;
      font-size: .85rem;
      font-weight: 600;
      cursor: pointer;
    }
    .btn-add { background: #e0f2fe; color: #0369a1; width: 100%; margin-top: 2px; }
    .btn-del { background: #fee2e2; color: var(--danger); padding: 8px 10px; line-height: 1; }
    .btn-save { background: var(--ok); color: #fff; width: 100%; font-size: .96rem; padding: 11px; }
    .btn-pdf { background: var(--primary); color: #fff; text-decoration: none; display: inline-block; text-align: center; padding: 10px 14px; border-radius: 8px; font-weight: 600; }
    .panel { display: none; }
    .panel.active { display: block; }
    .alert {
      padding: 10px 12px;
      border-radius: 9px;
      margin-bottom: 10px;
      font-size: .88rem;
    }
    .alert-ok { background: #dcfce7; color: #14532d; border: 1px solid #86efac; }
    .alert-err { background: #fee2e2; color: #7f1d1d; border: 1px solid #fca5a5; }
    .neg { color: var(--danger); }
    table.hist { width: 100%; border-collapse: collapse; font-size: .84rem; }
    table.hist th, table.hist td { border-bottom: 1px solid #e2e8f0; padding: 7px 5px; text-align: left; }

    .brand-box {
      display: flex;
      align-items: center;
      gap: 8px;
      min-width: 0;
    }
    .brand-logo-wrap {
      background: #ffffff;
      padding: 3px 7px;
      border-radius: 7px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .brand-logo-wrap img {
      height: 28px;
      width: auto;
      max-width: 140px;
      object-fit: contain;
      display: block;
    }
    @media (max-width: 480px) {
      .brand-logo-wrap img {
        height: 22px;
        max-width: 105px;
      }
      header h1 {
        font-size: .86rem;
      }
    }
  </style>
</head>
<body>
  <header>
    <div class="brand-box">
      <div class="brand-logo-wrap">
        <img src="assets/logo-svdist.jpg" alt="Sanchez Vera Distribuciones" />
      </div>
      <h1>Liquidación Diaria de Ruta</h1>
    </div>
    <span class="badge-num" id="badgeNumero">NUEVA</span>
  </header>

  <nav class="tabs-bar" id="tabsBar">
    <button type="button" class="tab-btn active" data-tab="inventario">1. Inventario</button>
    <button type="button" class="tab-btn" data-tab="caja">2. Caja</button>
    <button type="button" class="tab-btn" data-tab="devoluciones">3. Devoluciones</button>
    <button type="button" class="tab-btn" data-tab="creditos">4. Créditos</button>
    <button type="button" class="tab-btn" data-tab="cobros">5. Cobros</button>
    <button type="button" class="tab-btn" data-tab="depositos">6. Depósitos</button>
    <button type="button" class="tab-btn" data-tab="gastos">7. Gastos</button>
    <button type="button" class="tab-btn" data-tab="historial">Historial</button>
  </nav>

  <main class="container">
    <div id="mensajeBox"></div>

    <!-- Cabecera compacta sin títulos sobre cajas de texto -->
    <section class="card">
      <div class="form-grid">
        <input type="date" id="fecha" class="manual" aria-label="Fecha" value="<?= htmlspecialchars($hoy) ?>" />
        <input type="text" id="linea_producto" class="manual" aria-label="Línea Producto" placeholder="Línea Producto (Ej. Polaca)" />
        <input type="text" id="ruta_camion" class="manual" aria-label="Ruta o Camión" placeholder="Ruta / Camión (Ej. Ruta 01)" />
        <input type="text" id="responsable" class="manual" aria-label="Responsable Vendedor" placeholder="Responsable (Vendedor)" />
        <input type="text" id="supervisor" class="manual" aria-label="Supervisor" placeholder="Supervisor" />
      </div>
    </section>

    <div class="layout-grid">
      <div>
        <!-- 1. INVENTARIO DETALLADO / VALORIZADO -->
        <section class="card panel active" id="panel-inventario">
          <h2>1. Movimiento de Mercadería</h2>

          <!-- Subbloque A: Saldo Inicial -->
          <div class="inv-subblock">
            <div class="inv-subhead">
              <span>A. Retorno día anterior / Saldo Inicial (+)</span>
              <span id="sub-SALDO_INICIAL">$0.00</span>
            </div>
            <div id="lista-SALDO_INICIAL"></div>
            <button type="button" class="btn btn-add" onclick="agregarFilaInventario('SALDO_INICIAL')">+ Agregar producto / saldo inicial</button>
          </div>

          <!-- Subbloque B: Carga del Día -->
          <div class="inv-subblock">
            <div class="inv-subhead">
              <span>B. Carga / Pedido nuevo del día (+)</span>
              <span id="sub-CARGA_DIA">$0.00</span>
            </div>
            <div id="lista-CARGA_DIA"></div>
            <button type="button" class="btn btn-add" onclick="agregarFilaInventario('CARGA_DIA')">+ Agregar producto / carga del día</button>
          </div>

          <!-- Subbloque C: Retorno Final -->
          <div class="inv-subblock">
            <div class="inv-subhead">
              <span>C. Retorno fin del día / Saldo Final (-)</span>
              <span id="sub-RETORNO_FINAL">$0.00</span>
            </div>
            <div id="lista-RETORNO_FINAL"></div>
            <button type="button" class="btn btn-add" onclick="agregarFilaInventario('RETORNO_FINAL')">+ Agregar producto / retorno final</button>
          </div>

          <div style="margin-top:8px;">
            <div class="calc-row"><span>Total Mercadería Disponible (A + B)</span><strong id="outDisponible">$0.00</strong></div>
            <div class="calc-row"><span>Retorno fin del día (C) (-)</span><strong id="outRetornoInv">$0.00</strong></div>
            <div class="calc-row"><span>Devoluciones / Cambios / Degustación (-)</span><strong id="outDevInv">$0.00</strong></div>
            <div class="calc-row total"><span>VENTA NETA DEL DÍA (=)</span><strong id="outVentaNeta">$0.00</strong></div>
          </div>
        </section>

        <!-- 2. CAJA -->
        <section class="card panel" id="panel-caja">
          <h2>2. Liquidación de Caja y Efectivo ($)</h2>
          <div class="calc-row"><span>Venta Neta del Día (+)</span><strong id="cVentaNeta">$0.00</strong></div>
          <div class="calc-row"><span>Cobros de Créditos Anteriores (+)</span><strong id="cCobros">$0.00</strong></div>
          <div class="calc-row"><span>Ventas a Crédito / Fiado del Día (-)</span><strong id="cCreditos">$0.00</strong></div>
          <div class="calc-row"><span>Transferencias / Depósitos Bancarios (-)</span><strong id="cDepositos">$0.00</strong></div>
          <div class="calc-row"><span>Gastos Operativos de Ruta (-)</span><strong id="cGastos">$0.00</strong></div>
          <div class="calc-row total"><span>EFECTIVO TEÓRICO A ENTREGAR (=)</span><strong id="cEfectivoTeorico">$0.00</strong></div>
          <div style="display:grid; grid-template-columns: 1fr 1fr; gap:8px; margin-top:10px;">
            <div>
              <span class="inline-label">Efectivo Físico Entregado ($)</span>
              <input type="number" step="0.01" id="efectivo_fisico" class="manual recalc" placeholder="Efectivo entregado ($)" />
            </div>
            <div>
              <span class="inline-label">Diferencia de Caja</span>
              <input type="text" id="outDiferenciaCaja" readonly value="$0.00" />
            </div>
          </div>
        </section>

        <!-- 3. DEVOLUCIONES -->
        <section class="card panel" id="panel-devoluciones">
          <h2>3. Devoluciones, Cambios y Degustación</h2>
          <div id="lista-DEVOLUCIONES"></div>
          <button type="button" class="btn btn-add" onclick="agregarFilaDevolucion()">+ Agregar devolución / cambio</button>
        </section>

        <!-- 4. CRÉDITOS -->
        <section class="card panel" id="panel-creditos">
          <h2>4. Créditos Otorgados Hoy (Fiado)</h2>
          <div id="lista-CREDITOS"></div>
          <button type="button" class="btn btn-add" onclick="agregarFila('CREDITOS', 'Cliente', 'N° Nota / Factura')">+ Agregar crédito</button>
        </section>

        <!-- 5. COBROS -->
        <section class="card panel" id="panel-cobros">
          <h2>5. Cobros de Créditos Anteriores</h2>
          <div id="lista-COBROS"></div>
          <button type="button" class="btn btn-add" onclick="agregarFila('COBROS', 'Cliente', 'Forma de Pago')">+ Agregar cobro</button>
        </section>

        <!-- 6. DEPÓSITOS -->
        <section class="card panel" id="panel-depositos">
          <h2>6. Transferencias y Depósitos Bancarios</h2>
          <div id="lista-DEPOSITOS"></div>
          <button type="button" class="btn btn-add" onclick="agregarFila('DEPOSITOS', 'Cliente / Banco', 'N° Comprobante')">+ Agregar transferencia / depósito</button>
        </section>

        <!-- 7. GASTOS -->
        <section class="card panel" id="panel-gastos">
          <h2>7. Gastos de Ruta</h2>
          <div id="lista-GASTOS"></div>
          <button type="button" class="btn btn-add" onclick="agregarFila('GASTOS', 'Concepto (Gasolina, Parqueo...)', 'Soporte (Factura / Recibo)')">+ Agregar gasto</button>
        </section>

        <!-- HISTORIAL -->
        <section class="card panel" id="panel-historial">
          <h2>Liquidaciones Guardadas</h2>
          <div style="overflow-x:auto;">
            <table class="hist">
              <thead>
                <tr>
                  <th>Número</th>
                  <th>Fecha</th>
                  <th>Ruta</th>
                  <th>Venta Neta</th>
                  <th>Diferencia</th>
                  <th>PDF</th>
                </tr>
              </thead>
              <tbody id="tbodyHistorial"></tbody>
            </table>
          </div>
        </section>
      </div>

      <!-- Resumen lateral / inferior siempre visible -->
      <aside class="card">
        <h2>Resumen de Cuadre</h2>
        <div class="calc-row"><span>Saldo Inicial (+)</span><strong id="sumSaldoIni">$0.00</strong></div>
        <div class="calc-row"><span>Carga Día (+)</span><strong id="sumCarga">$0.00</strong></div>
        <div class="calc-row"><span>Retorno Final (-)</span><strong id="sumRetorno">$0.00</strong></div>
        <div class="calc-row"><span>Devoluciones (-)</span><strong id="sumDev">$0.00</strong></div>
        <div class="calc-row total"><span>Venta Neta (=)</span><strong id="sumVentaNeta">$0.00</strong></div>
        <div class="calc-row"><span>Créditos Hoy (-)</span><strong id="sumCred">$0.00</strong></div>
        <div class="calc-row"><span>Cobros Ant. (+)</span><strong id="sumCob">$0.00</strong></div>
        <div class="calc-row"><span>Depósitos/Transf. (-)</span><strong id="sumDep">$0.00</strong></div>
        <div class="calc-row"><span>Gastos Ruta (-)</span><strong id="sumGast">$0.00</strong></div>
        <div class="calc-row total"><span>Efectivo Teórico</span><strong id="sumTeorico">$0.00</strong></div>
        <div class="calc-row"><span>Diferencia Caja</span><strong id="sumDif">$0.00</strong></div>
        <div class="calc-row"><span>Estado Cuadre</span><strong id="sumEstado">CUADRADO</strong></div>

        <div style="margin-top:12px; display:flex; flex-direction:column; gap:8px;">
          <button type="button" class="btn btn-save" id="btnGuardar">Grabar Liquidación (N° Único)</button>
          <div id="linkPdfContainer"></div>
        </div>
      </aside>
    </div>
  </main>

  <script>
    const fmt = v => (Number(v) || 0).toLocaleString('es-EC', { style: 'currency', currency: 'USD' });
    const num = v => parseFloat(v) || 0;

    // Pestañas
    document.querySelectorAll('.tab-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('panel-' + btn.dataset.tab).classList.add('active');
        if (btn.dataset.tab === 'historial') cargarHistorial();
      });
    });

    // Filas para Inventario sin labels (Descripción + Cant + P. Unit + Total + X)
    function agregarFilaInventario(grupo) {
      const cont = document.getElementById('lista-' + grupo);
      const div = document.createElement('div');
      div.className = 'item-card';
      div.dataset.grupo = grupo;
      div.dataset.tipo = 'INVENTARIO';
      div.innerHTML = `
        <div class="inv-fields">
          <input type="text" class="manual f-c1 col-desc" aria-label="Descripción" placeholder="Descripción de producto" />
          <input type="number" step="0.001" min="0" class="manual f-cant" aria-label="Cantidad" placeholder="Cant." />
          <input type="number" step="0.0001" min="0" class="manual f-precio" aria-label="Precio Unitario" placeholder="P. Unit ($)" />
          <input type="number" step="0.01" class="manual f-val" aria-label="Total" placeholder="Total ($)" />
          <button type="button" class="btn btn-del" title="Eliminar">✕</button>
        </div>
      `;

      const inpCant   = div.querySelector('.f-cant');
      const inpPrecio = div.querySelector('.f-precio');
      const inpTotal  = div.querySelector('.f-val');

      function actualizarLineaInventario() {
        const cantStr = inpCant.value.trim();
        const precStr = inpPrecio.value.trim();
        const c = num(cantStr);
        const p = num(precStr);

        if (cantStr !== '' && precStr !== '' && c > 0 && p > 0) {
          inpTotal.value = (Math.round(c * p * 100) / 100).toFixed(2);
          inpTotal.readOnly = true;
          inpTotal.classList.remove('manual');
        } else {
          inpTotal.readOnly = false;
          inpTotal.classList.add('manual');
        }
        recalcular();
      }

      inpCant.addEventListener('input', actualizarLineaInventario);
      inpPrecio.addEventListener('input', actualizarLineaInventario);
      inpTotal.addEventListener('input', recalcular);

      div.querySelector('.btn-del').addEventListener('click', () => {
        div.remove();
        recalcular();
      });

      cont.appendChild(div);
      recalcular();
    }

    // Filas para Devoluciones sin labels (Cliente/Motivo + Tipo + Cant + P. Unit + Total + X)
    function agregarFilaDevolucion() {
      const cont = document.getElementById('lista-DEVOLUCIONES');
      const div = document.createElement('div');
      div.className = 'item-card';
      div.dataset.grupo = 'DEVOLUCIONES';
      div.dataset.tipo = 'DEVOLUCION_DET';
      div.innerHTML = `
        <div class="dev-fields">
          <input type="text" class="manual f-c1 col-half" aria-label="Cliente o Motivo" placeholder="Cliente / Motivo" />
          <input type="text" class="manual f-c2 col-half" aria-label="Tipo" placeholder="Tipo / Producto" />
          <input type="number" step="0.001" min="0" class="manual f-cant" aria-label="Cantidad" placeholder="Cant." />
          <input type="number" step="0.0001" min="0" class="manual f-precio" aria-label="Precio Unitario" placeholder="P. Unit ($)" />
          <input type="number" step="0.01" class="manual f-val" aria-label="Total" placeholder="Total ($)" />
          <button type="button" class="btn btn-del" title="Eliminar">✕</button>
        </div>
      `;

      const inpCant   = div.querySelector('.f-cant');
      const inpPrecio = div.querySelector('.f-precio');
      const inpTotal  = div.querySelector('.f-val');

      function actualizarLineaDevolucion() {
        const cantStr = inpCant.value.trim();
        const precStr = inpPrecio.value.trim();
        const c = num(cantStr);
        const p = num(precStr);

        if (cantStr !== '' && precStr !== '' && c > 0 && p > 0) {
          inpTotal.value = (Math.round(c * p * 100) / 100).toFixed(2);
          inpTotal.readOnly = true;
          inpTotal.classList.remove('manual');
        } else {
          inpTotal.readOnly = false;
          inpTotal.classList.add('manual');
        }
        recalcular();
      }

      inpCant.addEventListener('input', actualizarLineaDevolucion);
      inpPrecio.addEventListener('input', actualizarLineaDevolucion);
      inpTotal.addEventListener('input', recalcular);

      div.querySelector('.btn-del').addEventListener('click', () => {
        div.remove();
        recalcular();
      });

      cont.appendChild(div);
      recalcular();
    }

    // Filas para los grupos 4 al 7 sin labels
    function agregarFila(grupo, ph1 = 'Detalle', ph2 = 'Referencia') {
      const cont = document.getElementById('lista-' + grupo);
      const div = document.createElement('div');
      div.className = 'item-card';
      div.dataset.grupo = grupo;
      div.dataset.tipo = 'FINANCIERO';
      div.innerHTML = `
        <div class="item-fields">
          <input type="text" class="manual f-c1 col-full" aria-label="${ph1}" placeholder="${ph1}" />
          <input type="text" class="manual f-c2 col-full" aria-label="${ph2}" placeholder="${ph2}" />
          <input type="number" step="0.01" class="manual f-val" aria-label="Valor" placeholder="Valor ($)" />
          <button type="button" class="btn btn-del" title="Eliminar">✕</button>
        </div>
      `;
      div.querySelector('.btn-del').addEventListener('click', () => {
        div.remove();
        recalcular();
      });
      div.querySelectorAll('.f-val').forEach(inp => inp.addEventListener('input', recalcular));
      cont.appendChild(div);
      recalcular();
    }

    function sumarGrupo(grupo) {
      let total = 0;
      document.querySelectorAll(`.item-card[data-grupo="${grupo}"] .f-val`).forEach(inp => {
        total += num(inp.value);
      });
      return Math.round(total * 100) / 100;
    }

    function recalcular() {
      const saldoIni = sumarGrupo('SALDO_INICIAL');
      const cargaDia = sumarGrupo('CARGA_DIA');
      const retFin   = sumarGrupo('RETORNO_FINAL');
      const efFisico = num(document.getElementById('efectivo_fisico').value);

      const dev  = sumarGrupo('DEVOLUCIONES');
      const cred = sumarGrupo('CREDITOS');
      const cob  = sumarGrupo('COBROS');
      const dep  = sumarGrupo('DEPOSITOS');
      const gast = sumarGrupo('GASTOS');

      document.getElementById('sub-SALDO_INICIAL').textContent = fmt(saldoIni);
      document.getElementById('sub-CARGA_DIA').textContent     = fmt(cargaDia);
      document.getElementById('sub-RETORNO_FINAL').textContent = fmt(retFin);

      const disp = saldoIni + cargaDia;
      const ventaNeta = disp - retFin - dev;
      const efTeorico = ventaNeta + cob - cred - dep - gast;
      const difCaja = efFisico - efTeorico;
      const estado = Math.abs(difCaja) < 0.01 ? 'CUADRADO' : 'REVISAR DIF.';

      document.getElementById('outDisponible').textContent = fmt(disp);
      document.getElementById('outRetornoInv').textContent = fmt(retFin);
      document.getElementById('outDevInv').textContent = fmt(dev);
      document.getElementById('outVentaNeta').textContent = fmt(ventaNeta);

      document.getElementById('cVentaNeta').textContent = fmt(ventaNeta);
      document.getElementById('cCobros').textContent = fmt(cob);
      document.getElementById('cCreditos').textContent = fmt(cred);
      document.getElementById('cDepositos').textContent = fmt(dep);
      document.getElementById('cGastos').textContent = fmt(gast);
      document.getElementById('cEfectivoTeorico').textContent = fmt(efTeorico);

      const outDif = document.getElementById('outDiferenciaCaja');
      outDif.value = fmt(difCaja);
      outDif.classList.toggle('neg', difCaja < -0.009);

      document.getElementById('sumSaldoIni').textContent = fmt(saldoIni);
      document.getElementById('sumCarga').textContent = fmt(cargaDia);
      document.getElementById('sumRetorno').textContent = fmt(retFin);
      document.getElementById('sumVentaNeta').textContent = fmt(ventaNeta);
      document.getElementById('sumDev').textContent = fmt(dev);
      document.getElementById('sumCred').textContent = fmt(cred);
      document.getElementById('sumCob').textContent = fmt(cob);
      document.getElementById('sumDep').textContent = fmt(dep);
      document.getElementById('sumGast').textContent = fmt(gast);
      document.getElementById('sumTeorico').textContent = fmt(efTeorico);

      const sumDif = document.getElementById('sumDif');
      sumDif.textContent = fmt(difCaja);
      sumDif.classList.toggle('neg', difCaja < -0.009);
      document.getElementById('sumEstado').textContent = estado;
    }

    document.querySelectorAll('.recalc').forEach(el => el.addEventListener('input', recalcular));

    document.getElementById('btnGuardar').addEventListener('click', async () => {
      const btn = document.getElementById('btnGuardar');
      btn.disabled = true;
      btn.textContent = 'Grabando...';

      const items = [];
      document.querySelectorAll('.item-card').forEach(card => {
        const usaDetalleCantPrecio = card.dataset.tipo === 'INVENTARIO' || card.dataset.tipo === 'DEVOLUCION_DET';
        items.push({
          grupo: card.dataset.grupo,
          columna_1: card.querySelector('.f-c1').value,
          columna_2: card.dataset.tipo === 'INVENTARIO' ? '' : (card.querySelector('.f-c2')?.value || ''),
          cantidad: usaDetalleCantPrecio ? (card.querySelector('.f-cant')?.value || null) : null,
          precio_unitario: usaDetalleCantPrecio ? (card.querySelector('.f-precio')?.value || null) : null,
          valor: card.querySelector('.f-val').value
        });
      });

      const payload = {
        fecha: document.getElementById('fecha').value,
        linea_producto: document.getElementById('linea_producto').value,
        ruta_camion: document.getElementById('ruta_camion').value,
        responsable: document.getElementById('responsable').value,
        supervisor: document.getElementById('supervisor').value,
        efectivo_fisico: document.getElementById('efectivo_fisico').value,
        items
      };

      const msgBox = document.getElementById('mensajeBox');
      try {
        const res = await fetch('api/guardar.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (!data.ok) {
          msgBox.innerHTML = `<div class="alert alert-err">${data.error}</div>`;
          return;
        }
        document.getElementById('badgeNumero').textContent = data.numero_liquidacion;
        msgBox.innerHTML = `<div class="alert alert-ok">Liquidación grabada con número <strong>${data.numero_liquidacion}</strong> (${data.estado_cuadre}).</div>`;
        document.getElementById('linkPdfContainer').innerHTML =
          `<a class="btn-pdf" href="${data.pdf_url}" target="_blank">Descargar / Ver PDF (${data.numero_liquidacion})</a>`;
      } catch (err) {
        msgBox.innerHTML = `<div class="alert alert-err">Error de red al guardar.</div>`;
      } finally {
        btn.disabled = false;
        btn.textContent = 'Grabar Liquidación (N° Único)';
      }
    });

    async function cargarHistorial() {
      const tbody = document.getElementById('tbodyHistorial');
      tbody.innerHTML = '<tr><td colspan="6">Cargando...</td></tr>';
      const res = await fetch('api/listar.php');
      const data = await res.json();
      if (!data.ok || !data.rows.length) {
        tbody.innerHTML = '<tr><td colspan="6">Sin registros aún.</td></tr>';
        return;
      }
      tbody.innerHTML = data.rows.map(r => `
        <tr>
          <td><strong>${r.numero_liquidacion}</strong></td>
          <td>${r.fecha}</td>
          <td>${r.ruta_camion}</td>
          <td>${fmt(r.venta_neta)}</td>
          <td class="${Number(r.diferencia_caja) < 0 ? 'neg' : ''}">${fmt(r.diferencia_caja)}</td>
          <td><a href="pdf/generar.php?numero=${encodeURIComponent(r.numero_liquidacion)}" target="_blank">PDF</a></td>
        </tr>
      `).join('');
    }

    agregarFilaInventario('SALDO_INICIAL');
    agregarFilaInventario('CARGA_DIA');
    agregarFilaInventario('RETORNO_FINAL');

    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('sw.js').catch(() => {});
    }
    recalcular();
  </script>
</body>
</html>