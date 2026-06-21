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
if (empty($datos['reto_id'])) { echo json_encode(['error' => 'Reto requerido']); exit; }

try {
    $db   = conectarDB();
    $stmt = $db->prepare("SELECT titulo FROM retos_sociales WHERE id=?");
    $stmt->execute([$datos['reto_id']]);
    $reto = $stmt->fetch();
    if (!$reto) { echo json_encode(['error' => 'Reto no encontrado']); exit; }

    $stmt = $db->prepare("
        INSERT IGNORE INTO retos_sociales_participantes (reto_id, usuario_id)
        VALUES (?,?)
    ");
    $stmt->execute([$datos['reto_id'], $usuario['id']]);
    echo json_encode(['mensaje' => '¡Te uniste al reto: '.$reto['titulo'].'!']);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>