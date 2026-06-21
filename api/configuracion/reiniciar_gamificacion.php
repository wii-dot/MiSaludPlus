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

try {
    $db = conectarDB();
    $id = $usuario['id'];
    $db->prepare("DELETE FROM puntos           WHERE usuario_id=?")->execute([$id]);
    $db->prepare("DELETE FROM usuario_insignias WHERE usuario_id=?")->execute([$id]);
    $db->prepare("DELETE FROM usuario_retos    WHERE usuario_id=?")->execute([$id]);
    $db->prepare("UPDATE usuarios SET puntos_total=0, nivel_id=1 WHERE id=?")->execute([$id]);
    echo json_encode(['mensaje' => 'Gamificación reiniciada correctamente']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>