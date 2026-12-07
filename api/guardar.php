<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'JSON inválido']);
    exit;
}

$fecha         = $input['fecha'] ?? date('Y-m-d');
$lineaProducto = trim($input['linea_producto'] ?? '');
$rutaCamion    = trim($input['ruta_camion'] ?? '');
$responsable   = trim($input['responsable'] ?? '');
$supervisor    = trim($input['supervisor'] ?? '');

if ($lineaProducto === '' || $rutaCamion === '' || $responsable === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Completa Línea, Ruta/Camión y Responsable']);
    exit;
}

$efectivoFisico = round((float)($input['efectivo_fisico'] ?? 0), 2);
$items = is_array($input['items'] ?? null) ? $input['items'] : [];

$totalesGrupo = [
    'SALDO_INICIAL' => 0.0,
    'CARGA_DIA'     => 0.0,
    'RETORNO_FINAL' => 0.0,
    'DEVOLUCIONES'  => 0.0,
    'CREDITOS'      => 0.0,
    'COBROS'        => 0.0,
    'DEPOSITOS'     => 0.0,
    'GASTOS'        => 0.0,
];

$itemsLimpios = [];
foreach ($items as $it) {
    $grupo = strtoupper(trim($it['grupo'] ?? ''));
    if (!isset($totalesGrupo[$grupo])) continue;

    $c1 = trim($it['columna_1'] ?? '');
    $c2 = trim($it['columna_2'] ?? '');

    $rawCant   = $it['cantidad'] ?? null;
    $rawPrecio = $it['precio_unitario'] ?? null;

    $cant   = ($rawCant !== null && $rawCant !== '' && (float)$rawCant > 0) ? round((float)$rawCant, 3) : null;
    $precio = ($rawPrecio !== null && $rawPrecio !== '' && (float)$rawPrecio > 0) ? round((float)$rawPrecio, 4) : null;

    if ($cant !== null && $precio !== null) {
        $val = round($cant * $precio, 2);
    } else {
        $val = round((float)($it['valor'] ?? 0), 2);
    }

    if ($c1 === '' && $val == 0.0 && $cant === null && $precio === null) continue;

    $totalesGrupo[$grupo] = round($totalesGrupo[$grupo] + $val, 2);
    $itemsLimpios[] = [
        'grupo'           => $grupo,
        'columna_1'       => $c1 !== '' ? $c1 : 'Sin descripción',
        'columna_2'       => $c2,
        'cantidad'        => $cant,
        'precio_unitario' => $precio,
        'valor'           => $val
    ];
}

// 1. Movimiento de mercadería valorizada (desde los grupos detallados)
$saldoInicial      = $totalesGrupo['SALDO_INICIAL'];
$cargaDia          = $totalesGrupo['CARGA_DIA'];
$retornoFinal      = $totalesGrupo['RETORNO_FINAL'];
$totalDisponible   = round($saldoInicial + $cargaDia, 2);
$totalDevoluciones = $totalesGrupo['DEVOLUCIONES'];
$ventaNeta         = round($totalDisponible - $retornoFinal - $totalDevoluciones, 2);

// 2. Liquidación de caja y efectivo
$totalCreditos  = $totalesGrupo['CREDITOS'];
$totalCobros    = $totalesGrupo['COBROS'];
$totalDepositos = $totalesGrupo['DEPOSITOS'];
$totalGastos    = $totalesGrupo['GASTOS'];

$efectivoTeorico = round($ventaNeta + $totalCobros - $totalCreditos - $totalDepositos - $totalGastos, 2);
$diferenciaCaja  = round($efectivoFisico - $efectivoTeorico, 2);
$estadoCuadre    = (abs($diferenciaCaja) < 0.01) ? 'CUADRADO' : 'REVISAR DIF.';

try {
    $pdo->beginTransaction();

    $prefijo = 'LIQ-' . str_replace('-', '', $fecha) . '-';
    $stmt = $pdo->prepare("SELECT numero_liquidacion FROM liquidaciones WHERE numero_liquidacion LIKE ? ORDER BY id DESC LIMIT 1 FOR UPDATE");
    $stmt->execute([$prefijo . '%']);
    $ultimo = $stmt->fetchColumn();

    $secuencial = 1;
    if ($ultimo && preg_match('/-(\d+)$/', $ultimo, $m)) {
        $secuencial = ((int)$m[1]) + 1;
    }
    $numeroLiquidacion = $prefijo . str_pad((string)$secuencial, 4, '0', STR_PAD_LEFT);

    $sqlIns = "INSERT INTO liquidaciones (
        numero_liquidacion, fecha, linea_producto, ruta_camion, responsable, supervisor, estado_cuadre,
        saldo_inicial, carga_dia, total_disponible, retorno_final, total_devoluciones, venta_neta,
        total_creditos, total_cobros, total_depositos, total_gastos,
        efectivo_teorico, efectivo_fisico, diferencia_caja
    ) VALUES (
        :num, :fecha, :linea, :ruta, :resp, :sup, :estado,
        :saldo_ini, :carga, :disp, :ret_fin, :dev, :venta_neta,
        :cred, :cob, :dep, :gast,
        :ef_teo, :ef_fis, :dif
    )";

    $stmtIns = $pdo->prepare($sqlIns);
    $stmtIns->execute([
        ':num'        => $numeroLiquidacion,
        ':fecha'      => $fecha,
        ':linea'      => $lineaProducto,
        ':ruta'       => $rutaCamion,
        ':resp'       => $responsable,
        ':sup'        => $supervisor,
        ':estado'     => $estadoCuadre,
        ':saldo_ini'  => $saldoInicial,
        ':carga'      => $cargaDia,
        ':disp'       => $totalDisponible,
        ':ret_fin'    => $retornoFinal,
        ':dev'        => $totalDevoluciones,
        ':venta_neta' => $ventaNeta,
        ':cred'       => $totalCreditos,
        ':cob'        => $totalCobros,
        ':dep'        => $totalDepositos,
        ':gast'       => $totalGastos,
        ':ef_teo'     => $efectivoTeorico,
        ':ef_fis'     => $efectivoFisico,
        ':dif'        => $diferenciaCaja
    ]);

    $liquidacionId = (int)$pdo->lastInsertId();

    if (!empty($itemsLimpios)) {
        $stmtItem = $pdo->prepare("INSERT INTO liquidacion_items (liquidacion_id, grupo, columna_1, columna_2, cantidad, precio_unitario, valor) VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($itemsLimpios as $row) {
            $stmtItem->execute([
                $liquidacionId,
                $row['grupo'],
                $row['columna_1'],
                $row['columna_2'],
                $row['cantidad'],
                $row['precio_unitario'],
                $row['valor']
            ]);
        }
    }

    $pdo->commit();

    echo json_encode([
        'ok' => true,
        'id' => $liquidacionId,
        'numero_liquidacion' => $numeroLiquidacion,
        'estado_cuadre' => $estadoCuadre,
        'venta_neta' => $ventaNeta,
        'efectivo_teorico' => $efectivoTeorico,
        'diferencia_caja' => $diferenciaCaja,
        'pdf_url' => 'pdf/generar.php?numero=' . urlencode($numeroLiquidacion)
    ]);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error al guardar: ' . $e->getMessage()]);
}
