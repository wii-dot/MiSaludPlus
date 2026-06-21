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

$q = trim($_GET['q'] ?? '');
if (strlen($q) < 2) { echo json_encode(['usuarios' => []]); exit; }

try {
    $db   = conectarDB();
    $stmt = $db->prepare("
        SELECT u.id, u.nombre,
               COALESCE(SUM(p.cantidad),0) as puntos
        FROM usuarios u
        LEFT JOIN puntos p ON p.usuario_id = u.id
        WHERE (u.nombre LIKE ? OR u.email LIKE ?)
        AND u.id != ?
        AND u.activo = 1
        GROUP BY u.id, u.nombre
        LIMIT 10
    ");
    $like = '%'.$q.'%';
    $stmt->execute([$like, $like, $usuario['id']]);
    echo json_encode(['usuarios' => $stmt->fetchAll()]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>