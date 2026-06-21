<?php
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../../config/database.php';
require_once '../../config/jwt.php';

// Verificar token
$headers = getallheaders();
$token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;
$usuario = verificarToken($token);

if (!$usuario) {
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);

if (empty($datos['categoria_id']) || empty($datos['descripcion']) || empty($datos['fecha'])) {
    echo json_encode(['error' => 'Categoría, descripción y fecha son obligatorios']);
    exit;
}

try {
    $db = conectarDB();

    $stmt = $db->prepare("
        INSERT INTO habitos 
        (usuario_id, categoria_id, descripcion, valor, unidad, fecha, hora, notas, latitud, longitud)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $usuario['id'],
        $datos['categoria_id'],
        $datos['descripcion'],
        $datos['valor']      ?? null,
        $datos['unidad']     ?? null,
        $datos['fecha'],
        $datos['hora']       ?? null,
        $datos['notas']      ?? null,
        $datos['latitud']    ?? null,
        $datos['longitud']   ?? null
    ]);

    echo json_encode([
        'mensaje' => 'Hábito registrado correctamente',
        'id'      => $db->lastInsertId()
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>