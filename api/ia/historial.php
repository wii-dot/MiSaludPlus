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
    $stmt = $db->prepare("
        SELECT * FROM analisis_ia
        WHERE usuario_id = ?
        ORDER BY fecha_creacion DESC
        LIMIT 20
    ");
    $stmt->execute([$usuario['id']]);
    $historial = $stmt->fetchAll();

    echo json_encode(['historial' => $historial]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>