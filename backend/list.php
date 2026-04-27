<?php
require_once 'db.php';
header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT *, DATE_FORMAT(created_at, '%d/%m/%Y %H:%i') as fecha FROM movimientos ORDER BY id DESC");
    echo json_encode($stmt->fetchAll());
} catch (Exception $e) {
    echo json_encode([]);
}