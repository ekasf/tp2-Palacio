<?php
function conectar(): PDO
{
    $host    = 'localhost';
    $base    = 'tp2_veterinaria';
    $usuario = 'root';
    $clave   = 'Programacion';

    $dsn = "mysql:host={$host};dbname={$base};charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $usuario, $clave, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'No se pudo conectar con la base de datos.']);
        exit;
    }
}
?>