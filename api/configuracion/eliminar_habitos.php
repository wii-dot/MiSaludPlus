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
    $db   = conectarDB();
    $stmt = $db->prepare("DELETE FROM habitos WHERE usuario_id=?");
    $stmt->execute([$usuario['id']]);
    echo json_encode(['mensaje' => 'Todos tus hábitos han sido eliminados']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>