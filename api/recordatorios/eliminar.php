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
if (empty($datos['id'])) { echo json_encode(['error' => 'ID requerido']); exit; }

try {
    $db   = conectarDB();
    $stmt = $db->prepare("DELETE FROM recordatorios WHERE id=? AND usuario_id=?");
    $stmt->execute([$datos['id'], $usuario['id']]);
    echo json_encode(['mensaje' => 'Recordatorio eliminado']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>