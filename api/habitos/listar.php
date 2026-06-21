<?php
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../../config/database.php';
require_once '../../config/jwt.php';

$headers = getallheaders();
$token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;
$usuario = verificarToken($token);

if (!$usuario) {
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

try {
    $db = conectarDB();

    $stmt = $db->prepare("
        SELECT h.*, c.nombre AS categoria, c.icono, c.color
        FROM habitos h
        JOIN categorias c ON h.categoria_id = c.id
        WHERE h.usuario_id = ?
        ORDER BY h.fecha DESC, h.hora DESC
        LIMIT 50
    ");

    $stmt->execute([$usuario['id']]);
    $habitos = $stmt->fetchAll();

    echo json_encode(['habitos' => $habitos]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>