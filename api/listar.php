<?php
require_once __DIR__ . '/db.php';

$stmt = $pdo->query("SELECT id, numero_liquidacion, fecha, ruta_camion, responsable, venta_neta, diferencia_caja, estado_cuadre FROM liquidaciones ORDER BY id DESC LIMIT 50");
echo json_encode(['ok' => true, 'rows' => $stmt->fetchAll()]);