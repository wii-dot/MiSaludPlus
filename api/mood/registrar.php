<?php
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../../config/database.php';
require_once '../../config/jwt.php';

$headers = getallheaders();
$token   = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;
$usuario = verificarToken($token);
if (!$usuario) { echo json_encode(['error' => 'No autorizado']); exit; }

$datos = json_decode(file_get_contents('php://input'), true);
if (empty($datos['estado'])) { echo json_encode(['error' => 'Estado requerido']); exit; }

$estadosValidos = ['feliz','normal','triste','cansado','ansioso','motivado'];
if (!in_array($datos['estado'], $estadosValidos)) {
    echo json_encode(['error' => 'Estado no válido']); exit;
}

try {
    $db   = conectarDB();
    $id   = $usuario['id'];
    $hoy  = date('Y-m-d');
    $hora = date('H:i:s');

    $stmt = $db->prepare("
        INSERT INTO estados_animo (usuario_id, estado, nota, fecha, hora)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE estado=VALUES(estado), nota=VALUES(nota), hora=VALUES(hora)
    ");
    $stmt->execute([$id, $datos['estado'], $datos['nota'] ?? null, $hoy, $hora]);

    echo json_encode(['mensaje' => 'Estado de ánimo registrado']);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>