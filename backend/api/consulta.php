<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../clases/Veterinario.php';

header('Content-Type: application/json; charset=utf-8');

$veterinario_id = (int) ($_GET['veterinario_id'] ?? 0);
$mascota_id     = (int) ($_GET['mascota_id'] ?? 0);

if ($veterinario_id <= 0 || $mascota_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Debe indicar veterinario_id y mascota_id.']);
    exit;
}

$pdo = conectar();

$stmt = $pdo->prepare(
    "SELECT veterinario_id, nombre, apellido, email, matricula, especialidad
     FROM veterinarios WHERE veterinario_id = :id"
);
$stmt->execute([':id' => $veterinario_id]);
$filaVet = $stmt->fetch();

if (!$filaVet) {
    http_response_code(404);
    echo json_encode(['error' => 'El veterinario no existe.']);
    exit;
}

$stmt = $pdo->prepare("SELECT mascota_id, nombre, especie FROM mascotas WHERE mascota_id = :id");
$stmt->execute([':id' => $mascota_id]);
$filaMascota = $stmt->fetch();

if (!$filaMascota) {
    http_response_code(404);
    echo json_encode(['error' => 'La mascota no existe.']);
    exit;
}

$veterinario = new Veterinario(
    (int) $filaVet['veterinario_id'],
    $filaVet['nombre'],
    $filaVet['apellido'],
    $filaVet['email'],
    $filaVet['matricula'],
    $filaVet['especialidad']
);

try {
    $costo = $veterinario->calcularCostoConsulta($filaMascota['especie']);

    echo json_encode([
        'veterinario' => $veterinario->getNombre() . ' ' . $veterinario->getApellido(),
        'mascota'     => $filaMascota['nombre'],
        'especie'     => $filaMascota['especie'],
        'costo'       => $costo,
    ]);
} catch (Exception $e) {
    http_response_code(422);
    echo json_encode(['error' => $e->getMessage()]);
}
?>