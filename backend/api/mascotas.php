<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../clases/Mascota.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = conectar();
$metodo = $_SERVER['REQUEST_METHOD'];

try {
    switch ($metodo) {

        case 'GET':
            $sql = "SELECT m.mascota_id, m.nombre, m.especie, m.edad, m.dueno_id,
                           CONCAT(d.nombre, ' ', d.apellido) AS dueno_nombre
                    FROM mascotas m
                    INNER JOIN duenos d ON d.dueno_id = m.dueno_id
                    WHERE 1=1";
            $params = [];

            if (!empty($_GET['nombre'])) {
                $sql .= " AND m.nombre LIKE :nombre";
                $params[':nombre'] = '%' . $_GET['nombre'] . '%';
            }
            if (!empty($_GET['especie'])) {
                $sql .= " AND m.especie = :especie";
                $params[':especie'] = $_GET['especie'];
            }
            if (!empty($_GET['dueno_id'])) {
                $sql .= " AND m.dueno_id = :dueno_id";
                $params[':dueno_id'] = (int) $_GET['dueno_id'];
            }

            $sql .= " ORDER BY m.mascota_id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            echo json_encode($stmt->fetchAll());
            break;

        case 'POST':
            $datos = json_decode(file_get_contents('php://input'), true) ?? $_POST;

            $mascota = new Mascota(
                0,                                     
                $datos['nombre']  ?? '',
                $datos['especie'] ?? '',
                (int) ($datos['edad'] ?? -1),
                (int) ($datos['dueno_id'] ?? 0)
            );

            $stmt = $pdo->prepare(
                "INSERT INTO mascotas (nombre, especie, edad, dueno_id)
                 VALUES (:nombre, :especie, :edad, :dueno_id)"
            );
            $stmt->execute([
                ':nombre'   => $mascota->getNombre(),
                ':especie'  => $mascota->getEspecie(),
                ':edad'     => $mascota->getEdad(),
                ':dueno_id' => $mascota->getDueno_id(),
            ]);

            $nuevoId = (int) $pdo->lastInsertId();
            http_response_code(201);
            echo json_encode([
                'mensaje'    => 'Mascota creada.',
                'mascota_id' => $nuevoId,
            ]);
            break;

        case 'PUT':
            $datos = json_decode(file_get_contents('php://input'), true) ?? [];
            $id = (int) ($datos['mascota_id'] ?? 0);

            if ($id <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Falta mascota_id.']);
                break;
            }

            $mascota = new Mascota(
                $id,
                $datos['nombre']  ?? '',
                $datos['especie'] ?? '',
                (int) ($datos['edad'] ?? -1),
                (int) ($datos['dueno_id'] ?? 0)
            );

            $stmt = $pdo->prepare(
                "UPDATE mascotas
                 SET nombre = :nombre, especie = :especie, edad = :edad, dueno_id = :dueno_id
                 WHERE mascota_id = :id"
            );
            $stmt->execute([
                ':nombre'   => $mascota->getNombre(),
                ':especie'  => $mascota->getEspecie(),
                ':edad'     => $mascota->getEdad(),
                ':dueno_id' => $mascota->getDueno_id(),
                ':id'       => $id,
            ]);

            echo json_encode(['mensaje' => 'Mascota modificada.']);
            break;

        case 'DELETE':
            $datos = json_decode(file_get_contents('php://input'), true) ?? [];
            $id = (int) ($datos['mascota_id'] ?? ($_GET['mascota_id'] ?? 0));

            if ($id <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Falta mascota_id.']);
                break;
            }

            $stmt = $pdo->prepare("DELETE FROM mascotas WHERE mascota_id = :id");
            $stmt->execute([':id' => $id]);

            echo json_encode(['mensaje' => 'Mascota eliminada.']);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido.']);
    }

} catch (Exception $e) {
    http_response_code(422);
    echo json_encode(['error' => $e->getMessage()]);
} catch (PDOException $e) {
    http_response_code(422);
    echo json_encode(['error' => 'Dato inválido: el dueño indicado no existe.']);
}
?>
