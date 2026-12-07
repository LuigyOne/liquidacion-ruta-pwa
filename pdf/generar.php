<?php
require_once __DIR__ . '/../api/db.php';

// Ajusta esta ruta según cómo instales Dompdf:
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} elseif (file_exists(__DIR__ . '/dompdf/autoload.inc.php')) {
    require_once __DIR__ . '/dompdf/autoload.inc.php';
} else {
    http_response_code(500);
    exit('Instala Dompdf en vendor/autoload.php o pdf/dompdf/autoload.inc.php para generar el PDF.');
}

use Dompdf\Dompdf;
use Dompdf\Options;

$numero = trim($_GET['numero'] ?? '');
if ($numero === '') {
    http_response_code(400);
    exit('Falta el parámetro numero.');
}

$stmt = $pdo->prepare("SELECT * FROM liquidaciones WHERE numero_liquidacion = ? LIMIT 1");
$stmt->execute([$numero]);
$liq = $stmt->fetch();

if (!$liq) {
    http_response_code(404);
    exit('Liquidación no encontrada.');
}

$stmtItems = $pdo->prepare("SELECT * FROM liquidacion_items WHERE liquidacion_id = ? ORDER BY id ASC");
$stmtItems->execute([$liq['id']]);
$allItems = $stmtItems->fetchAll();

// En $porGrupo agrega las 3 claves nuevas:
$porGrupo = [
    'SALDO_INICIAL' => [],
    'CARGA_DIA'     => [],
    'RETORNO_FINAL' => [],
    'DEVOLUCIONES'  => [],
    'CREDITOS'      => [],
    'COBROS'        => [],
    'DEPOSITOS'     => [],
    'GASTOS'        => [],
];
foreach ($allItems as $it) {
    if (isset($porGrupo[$it['grupo']])) {
        $porGrupo[$it['grupo']][] = $it;
    }
}

$money = fn($v) => '$' . number_format((float)$v, 2, ',', '.');
$h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');

// Justo después de cargar $liq y antes de ob_start();
$logoPath = realpath(__DIR__ . '/../assets/logo-svdist.jpg');
$logoSrc = '';
if ($logoPath && is_readable($logoPath)) {
    $mime = mime_content_type($logoPath) ?: 'image/jpeg';
    $logoSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
}

ob_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; }
  h2 { text-align: center; margin: 0 0 8px; font-size: 13px; background: #1e3a5f; color: #fff; padding: 6px; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
  th, td { border: 1px solid #64748b; padding: 4px 6px; }
  th { background: #e2e8f0; text-align: left; }
  .num { text-align: right; }
  .tot td { font-weight: bold; background: #f8fafc; }
  .sec { font-weight: bold; background: #dbeafe; margin-top: 8px; padding: 4px 6px; border: 1px solid #64748b; }

  .pdf-header-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 8px;
    border: 1px solid #64748b;
  }
  .pdf-header-table td {
    border: none;
    vertical-align: middle;
    padding: 6px 8px;
  }
  .pdf-logo-cell {
    width: 34%;
    background: #ffffff;
  }
  .pdf-logo-cell img {
    max-height: 44px;
    max-width: 190px;
    width: auto;
    height: auto;
  }
  .pdf-title-cell {
    width: 66%;
    background: #1e3a5f;
    color: #ffffff;
    text-align: right;
  }
  .pdf-title-main {
    font-size: 12px;
    font-weight: bold;
    margin: 0 0 2px;
  }
  .pdf-title-sub {
    font-size: 10px;
    margin: 0;
  }

</style>
</head>
<body>
  <table class="pdf-header-table">
    <tr>
      <td class="pdf-logo-cell">
        <?php if ($logoSrc !== ''): ?>
          <img src="<?= $logoSrc ?>" alt="Sanchez Vera Distribuciones" />
        <?php endif; ?>
      </td>
      <td class="pdf-title-cell">
        <div class="pdf-title-main">CONTROL DE LIQUIDACIÓN DIARIA DE RUTA</div>
        <div class="pdf-title-sub">N° <?= $h($liq['numero_liquidacion']) ?> — <?= $h($liq['estado_cuadre']) ?></div>
      </td>
    </tr>
  </table>
  <table>
    <tr>
      <th>Fecha</th><td><?= $h($liq['fecha']) ?></td>
      <th>Línea Producto</th><td><?= $h($liq['linea_producto']) ?></td>
      <th>Ruta / Camión</th><td><?= $h($liq['ruta_camion']) ?></td>
    </tr>
    <tr>
      <th>Responsable</th><td><?= $h($liq['responsable']) ?></td>
      <th>Supervisor</th><td><?= $h($liq['supervisor']) ?></td>
      <th>Estado Cuadre</th><td><strong><?= $h($liq['estado_cuadre']) ?></strong></td>
    </tr>
  </table>

  <div class="sec">1. MOVIMIENTO DE MERCADERÍA VALORIZADA ($)</div>
  <?php
  $invBloques = [
      'SALDO_INICIAL' => ['A. Detalle Retorno Día Anterior (Saldo Inicial)', 'saldo_inicial'],
      'CARGA_DIA'     => ['B. Detalle Carga / Pedido Nuevo del Día', 'carga_dia'],
      'RETORNO_FINAL' => ['C. Detalle Retorno Fin del Día (Saldo Final)', 'retorno_final'],
  ];
  foreach ($invBloques as $gKey => [$tituloInv, $campoTot]):
      if (empty($porGrupo[$gKey])) continue;
  ?>
    <div class="sec"><?= $h($tituloInv) ?></div>
    <table>
      <tr>
        <th>Descripción de Producto</th>
        <th class="num" style="width:14%;">Cantidad</th>
        <th class="num" style="width:16%;">P. Unitario</th>
        <th class="num" style="width:18%;">Total ($)</th>
      </tr>
      <?php foreach ($porGrupo[$gKey] as $row): ?>
        <tr>
          <td><?= $h($row['columna_1']) ?></td>
          <td class="num"><?= $row['cantidad'] !== null ? number_format((float)$row['cantidad'], 2, ',', '.') : '-' ?></td>
          <td class="num"><?= $row['precio_unitario'] !== null ? '$' . number_format((float)$row['precio_unitario'], 4, ',', '.') : '-' ?></td>
          <td class="num"><?= $money($row['valor']) ?></td>
        </tr>
      <?php endforeach; ?>
      <tr class="tot">
        <td colspan="3">Subtotal <?= $h($tituloInv) ?></td>
        <td class="num"><?= $money($liq[$campoTot]) ?></td>
      </tr>
    </table>
  <?php endforeach; ?>

  <table>
    <tr><th>Concepto</th><th>Signo</th><th class="num">Valor ($)</th></tr>
    <tr><td>Retorno valorizado día anterior (Saldo Inicial)</td><td>(+)</td><td class="num"><?= $money($liq['saldo_inicial']) ?></td></tr>
    <tr><td>Carga / Pedido nuevo del día</td><td>(+)</td><td class="num"><?= $money($liq['carga_dia']) ?></td></tr>
    <tr class="tot"><td>Total Mercadería Disponible</td><td>(=)</td><td class="num"><?= $money($liq['total_disponible']) ?></td></tr>
    <tr><td>Retorno valorizado fin del día (Saldo Final)</td><td>(-)</td><td class="num"><?= $money($liq['retorno_final']) ?></td></tr>
    <tr><td>Devoluciones / Cambios / Degustación</td><td>(-)</td><td class="num"><?= $money($liq['total_devoluciones']) ?></td></tr>
    <tr class="tot"><td>VENTA NETA DEL DÍA</td><td>(=)</td><td class="num"><?= $money($liq['venta_neta']) ?></td></tr>
  </table>

  <div class="sec">2. LIQUIDACIÓN DE CAJA Y EFECTIVO ($)</div>
  <table>
    <tr><th>Concepto</th><th>Signo</th><th class="num">Valor ($)</th></tr>
    <tr><td>Venta Neta del Día</td><td>(+)</td><td class="num"><?= $money($liq['venta_neta']) ?></td></tr>
    <tr><td>Cobros de Créditos Anteriores</td><td>(+)</td><td class="num"><?= $money($liq['total_cobros']) ?></td></tr>
    <tr><td>Ventas a Crédito / Fiado del Día</td><td>(-)</td><td class="num"><?= $money($liq['total_creditos']) ?></td></tr>
    <tr><td>Transferencias / Depósitos Bancarios</td><td>(-)</td><td class="num"><?= $money($liq['total_depositos']) ?></td></tr>
    <tr><td>Gastos Operativos de Ruta</td><td>(-)</td><td class="num"><?= $money($liq['total_gastos']) ?></td></tr>
    <tr class="tot"><td>EFECTIVO TEÓRICO A ENTREGAR</td><td>(=)</td><td class="num"><?= $money($liq['efectivo_teorico']) ?></td></tr>
    <tr><td>Efectivo Físico Entregado por Chofer</td><td>Input</td><td class="num"><?= $money($liq['efectivo_fisico']) ?></td></tr>
    <tr class="tot"><td>DIFERENCIA DE CAJA</td><td>(=)</td><td class="num"><?= $money($liq['diferencia_caja']) ?></td></tr>
  </table>

  <?php
  $gruposMeta = [
      'CREDITOS'     => ['4. CRÉDITOS OTORGADOS HOY (FIADO)', 'Cliente', 'N° Nota / Fact.'],
      'COBROS'       => ['5. COBROS DE CRÉDITOS ANTERIORES', 'Cliente', 'Forma Pago'],
      'DEPOSITOS'    => ['6. TRANSFERENCIAS Y DEPÓSITOS BANCARIOS', 'Cliente / Banco', 'N° Comprobante'],
      'GASTOS'       => ['7. GASTOS DE RUTA', 'Concepto', 'Soporte'],
  ]; 
  ?>
  <div class="sec">3. DEVOLUCIONES, CAMBIOS Y DEGUSTACIÓN</div>
  <table>
    <tr>
      <th>Cliente / Motivo</th>
      <th>Tipo</th>
      <th class="num" style="width:12%;">Cant.</th>
      <th class="num" style="width:15%;">P. Unit.</th>
      <th class="num" style="width:16%;">Total ($)</th>
    </tr>
    <?php foreach ($porGrupo['DEVOLUCIONES'] as $row): ?>
      <tr>
        <td><?= $h($row['columna_1']) ?></td>
        <td><?= $h($row['columna_2']) ?></td>
        <td class="num"><?= $row['cantidad'] !== null ? number_format((float)$row['cantidad'], 2, ',', '.') : '-' ?></td>
        <td class="num"><?= $row['precio_unitario'] !== null ? '$' . number_format((float)$row['precio_unitario'], 4, ',', '.') : '-' ?></td>
        <td class="num"><?= $money($row['valor']) ?></td>
      </tr>
    <?php endforeach; ?>
    <tr class="tot">
      <td colspan="4">Total 3. DEVOLUCIONES, CAMBIOS Y DEGUSTACIÓN</td>
      <td class="num"><?= $money($liq['total_devoluciones']) ?></td>
    </tr>
  </table>

  <?php foreach ($gruposMeta as $gKey => [$titulo, $col1, $col2]): ?>
    <div class="sec"><?= $h($titulo) ?></div>
    <table>
      <tr><th><?= $h($col1) ?></th><th><?= $h($col2) ?></th><th class="num">Valor ($)</th></tr>
      <?php foreach ($porGrupo[$gKey] as $row): ?>
        <tr>
          <td><?= $h($row['columna_1']) ?></td>
          <td><?= $h($row['columna_2']) ?></td>
          <td class="num"><?= $money($row['valor']) ?></td>
        </tr>
      <?php endforeach; ?>
      <tr class="tot">
        <td colspan="2">Total <?= $h($titulo) ?></td>
        <td class="num"><?php
          $mapTot = [
              'DEVOLUCIONES' => 'total_devoluciones',
              'CREDITOS'     => 'total_creditos',
              'COBROS'       => 'total_cobros',
              'DEPOSITOS'    => 'total_depositos',
              'GASTOS'       => 'total_gastos',
          ];
          echo $money($liq[$mapTot[$gKey]]);
        ?></td>
      </tr>
    </table>
  <?php endforeach; ?>
</body>
</html>
<?php
$html = ob_get_clean();

$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$dompdf->stream($liq['numero_liquidacion'] . '.pdf', ['Attachment' => true]);