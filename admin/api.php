<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../api/db.php';

$action = $_GET['action'] ?? '';

try {
    // 1. Listar liquidaciones con sus sustentos gerenciales
    if ($action === 'listar') {
        $sql = "SELECT
                    l.id,
                    l.numero_liquidacion,
                    l.fecha,
                    l.linea_producto,
                    l.ruta_camion,
                    l.responsable,
                    l.venta_neta,
                    l.total_depositos AS depositos_ruta,
                    l.total_gastos AS gastos_ruta,
                    l.diferencia_caja,
                    l.estado_cuadre,
                    COALESCE(s.num_factura_compra, '') AS num_factura_compra,
                    COALESCE(s.valor_compra, 0.00) AS valor_compra,
                    COALESCE(s.depositos_compra, 0.00) AS depositos_compra,
                    COALESCE(s.gastos_admin, 0.00) AS gastos_admin,
                    COALESCE(s.observacion, '') AS observacion
                FROM liquidaciones l
                LEFT JOIN liquidacion_sustentos s ON s.liquidacion_id = l.id
                ORDER BY l.fecha DESC, l.id DESC";
        $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['ok' => true, 'rows' => $rows]);
        exit;
    }

    // 2. Eliminar liquidación histórica (cascada borra items y sustentos)
    if ($action === 'eliminar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $id = (int)($input['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'ID inválido']);
            exit;
        }
        $stmt = $pdo->prepare("DELETE FROM liquidaciones WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['ok' => true]);
        exit;
    }

    // 3. Guardar o actualizar sustento de compra/gastos de una liquidación
    if ($action === 'guardar_sustento' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $liqId = (int)($input['liquidacion_id'] ?? 0);
        if ($liqId <= 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Liquidación no seleccionada']);
            exit;
        }

        $fact  = trim($input['num_factura_compra'] ?? '');
        $comp  = round((float)($input['valor_compra'] ?? 0), 2);
        $dep   = round((float)($input['depositos_compra'] ?? 0), 2);
        $gast  = round((float)($input['gastos_admin'] ?? 0), 2);
        $obs   = trim($input['observacion'] ?? '');

        $sql = "INSERT INTO liquidacion_sustentos
                    (liquidacion_id, num_factura_compra, valor_compra, depositos_compra, gastos_admin, observacion)
                VALUES
                    (:liq_id, :fact, :comp, :dep, :gast, :obs)
                ON DUPLICATE KEY UPDATE
                    num_factura_compra = VALUES(num_factura_compra),
                    valor_compra       = VALUES(valor_compra),
                    depositos_compra   = VALUES(depositos_compra),
                    gastos_admin       = VALUES(gastos_admin),
                    observacion        = VALUES(observacion)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':liq_id' => $liqId,
            ':fact'   => $fact,
            ':comp'   => $comp,
            ':dep'    => $dep,
            ':gast'   => $gast,
            ':obs'    => $obs
        ]);

        echo json_encode(['ok' => true]);
        exit;
    }

    // 4. Datos agregados por día para gráfico de Proyección
    if ($action === 'proyeccion') {
        $periodo = $_GET['periodo'] ?? 'mes';
        $ref     = $_GET['ref'] ?? '';
        $anio    = (int)($_GET['anio'] ?? date('Y'));

        $where = '';
        $params = [];

        if ($periodo === 'hoy') {
            $fecha = $ref !== '' ? $ref : date('Y-m-d');
            $where = "WHERE l.fecha = ?";
            $params = [$fecha];
        } elseif ($periodo === 'semana') {
            $semana = $ref !== '' ? (int)$ref : (int)date('W');
            // Modo 3 ISO-8601 (Lunes a Domingo)
            $where = "WHERE YEARWEEK(l.fecha, 3) = ?";
            $params = [($anio * 100) + $semana];
        } elseif ($periodo === 'mes') {
            $mes = $ref !== '' ? (int)$ref : (int)date('n');
            $where = "WHERE YEAR(l.fecha) = ? AND MONTH(l.fecha) = ?";
            $params = [$anio, $mes];
        } elseif ($periodo === 'trimestre') {
            $trim = $ref !== '' ? (int)$ref : (int)ceil(date('n') / 3);
            $where = "WHERE YEAR(l.fecha) = ? AND QUARTER(l.fecha) = ?";
            $params = [$anio, $trim];
        }

        $sql = "SELECT
                    l.fecha,
                    ROUND(SUM(COALESCE(s.valor_compra, 0)), 2) AS costos,
                    ROUND(SUM(l.venta_neta), 2) AS ventas,
                    ROUND(SUM(l.total_gastos + COALESCE(s.gastos_admin, 0)), 2) AS gastos,
                    ROUND(SUM(l.total_depositos), 2) AS depositos,
                    ROUND(SUM(COALESCE(s.depositos_compra, 0)), 2) AS pagos
                FROM liquidaciones l
                LEFT JOIN liquidacion_sustentos s ON s.liquidacion_id = l.id
                $where
                GROUP BY l.fecha
                ORDER BY l.fecha ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $series = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['ok' => true, 'series' => $series]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Acción no válida']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}