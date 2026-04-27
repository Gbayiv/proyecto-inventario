<?php
require_once 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!empty($data['nombre']) && !empty($data['lote']) && !empty($data['clasificacion'])) {
    try {
        $stmt = $pdo->prepare("INSERT INTO movimientos (nombre, lote, clasificacion) VALUES (?, ?, ?)");
        $stmt->execute([$data['nombre'], $data['lote'], $data['clasificacion']]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
}