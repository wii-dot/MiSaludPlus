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
if (empty($datos['contenido'])) { echo json_encode(['error' => 'Contenido requerido']); exit; }

try {
    $db   = conectarDB();
    $stmt = $db->prepare("
        INSERT INTO publicaciones (usuario_id, tipo, contenido, icono)
        VALUES (?,?,?,?)
    ");
    $stmt->execute([
        $usuario['id'],
        $datos['tipo']     ?? 'personalizado',
        $datos['contenido'],
        $datos['icono']    ?? '🌟'
    ]);
    echo json_encode(['mensaje' => 'Publicado exitosamente']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>