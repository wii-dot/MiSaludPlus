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

$periodo = $_GET['periodo'] ?? 'semana';

try {
    $db = conectarDB();

    $where = match($periodo) {
        'semana' => "AND p.fecha >= DATE_SUB(NOW(), INTERVAL 7 DAY)",
        'mes'    => "AND p.fecha >= DATE_SUB(NOW(), INTERVAL 30 DAY)",
        default  => ""
    };

    $stmt = $db->query("
        SELECT u.id, u.nombre,
               COALESCE(SUM(p.cantidad),0) as pts
        FROM usuarios u
        LEFT JOIN puntos p ON p.usuario_id = u.id $where
        GROUP BY u.id, u.nombre
        ORDER BY pts DESC
        LIMIT 20
    ");
    $ranking = $stmt->fetchAll();

    echo json_encode(['ranking' => $ranking]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>