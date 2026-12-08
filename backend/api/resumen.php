<?php
require_once __DIR__ . '/../config/conexion.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = conectar();

$stmt = $pdo->query(
    "SELECT COUNT(*) AS total,
            MIN(edad) AS edadMinima,
            MAX(edad) AS edadMaxima,
            AVG(edad) AS edadPromedio
     FROM mascotas"
);
$fila = $stmt->fetch();

echo json_encode([
    'total'        => (int) $fila['total'],
    'edadMinima'   => $fila['edadMinima'] !== null ? (int) $fila['edadMinima'] : null,
    'edadMaxima'   => $fila['edadMaxima'] !== null ? (int) $fila['edadMaxima'] : null,
    'edadPromedio' => $fila['edadPromedio'] !== null ? (float) $fila['edadPromedio'] : null,
]);
?>