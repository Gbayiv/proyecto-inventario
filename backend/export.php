<?php
require_once 'db.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=reporte_inventario.csv');

$output = fopen('php://output', 'w');
// BOM para que Excel detecte tildes correctamente
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

fputcsv($output, ['ID', 'Producto', 'Lote', 'Clasificación', 'Fecha Registro']);

$stmt = $pdo->query("SELECT id, nombre, lote, clasificacion, created_at FROM movimientos ORDER BY id DESC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}
fclose($output);