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

    // Mis amigos aceptados
    $stmt = $db->prepare("
        SELECT u.id, u.nombre,
               COALESCE(SUM(p.cantidad),0) as puntos
        FROM amigos a
        JOIN usuarios u ON u.id = CASE WHEN a.usuario_id=? THEN a.amigo_id ELSE a.usuario_id END
        LEFT JOIN puntos p ON p.usuario_id = u.id
        WHERE (a.usuario_id=? OR a.amigo_id=?)
        AND a.estado='aceptado'
        GROUP BY u.id, u.nombre
    ");
    $stmt->execute([$id, $id, $id]);
    $amigos = $stmt->fetchAll();

    // Solicitudes pendientes recibidas
    $stmt = $db->prepare("
        SELECT a.id, u.nombre, u.id as usuario_id
        FROM amigos a
        JOIN usuarios u ON u.id = a.usuario_id
        WHERE a.amigo_id=? AND a.estado='pendiente'
    ");
    $stmt->execute([$id]);
    $solicitudes = $stmt->fetchAll();

    echo json_encode([
        'amigos'      => $amigos,
        'solicitudes' => $solicitudes
    ]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>