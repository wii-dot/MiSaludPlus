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
$id    = $usuario['id'];

try {
    $db = conectarDB();

    if ($datos['accion'] === 'enviar') {
        $amigoId = $datos['amigo_id'];
        if ($amigoId == $id) { echo json_encode(['error' => 'No puedes agregarte a ti mismo']); exit; }
        $stmt = $db->prepare("INSERT IGNORE INTO amigos (usuario_id, amigo_id, estado) VALUES (?,?,'pendiente')");
        $stmt->execute([$id, $amigoId]);
        echo json_encode(['mensaje' => 'Solicitud enviada']);

    } elseif (in_array($datos['accion'], ['aceptado','rechazado'])) {
        $stmt = $db->prepare("
            UPDATE amigos SET estado=?, fecha_respuesta=NOW()
            WHERE id=? AND amigo_id=?
        ");
        $stmt->execute([$datos['accion'], $datos['solicitud_id'], $id]);
        echo json_encode(['mensaje' => 'Solicitud '.$datos['accion']]);
    }
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>