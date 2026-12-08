<?php
require_once __DIR__ . '/../config/conexion.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = conectar();

$sql = "SELECT dueno_id, nombre, apellido, email, telefono, direccion FROM duenos WHERE 1=1";
$params = [];

if (!empty($_GET['apellido'])) {
    $sql .= " AND apellido LIKE :apellido";
    $params[':apellido'] = '%' . $_GET['apellido'] . '%';
}

$sql .= " ORDER BY apellido, nombre";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
echo json_encode($stmt->fetchAll());
?>