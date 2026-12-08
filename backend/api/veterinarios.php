<?php
require_once __DIR__ . '/../config/conexion.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = conectar();
$stmt = $pdo->query(
    "SELECT veterinario_id, nombre, apellido, email, matricula, especialidad
     FROM veterinarios ORDER BY apellido, nombre"
);
echo json_encode($stmt->fetchAll());
?>