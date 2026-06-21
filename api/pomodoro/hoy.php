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
        SELECT * FROM sesiones_pomodoro
        WHERE usuario_id = ? AND fecha = CURDATE()
        ORDER BY fecha_creacion DESC
    ");
    $stmt->execute([$usuario['id']]);
    $sesiones = $stmt->fetchAll();

    // Stats de la semana
    $stmt = $db->prepare("
        SELECT
            COUNT(*) as total_sesiones,
            SUM(duracion_minutos) as total_minutos,
            COUNT(DISTINCT fecha) as dias_activos
        FROM sesiones_pomodoro
        WHERE usuario_id = ?
        AND tipo = 'trabajo'
        AND fecha >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    ");
    $stmt->execute([$usuario['id']]);
    $semana = $stmt->fetch();

    echo json_encode([
        'sesiones' => $sesiones,
        'semana'   => $semana
    ]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>