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

    // Últimos 30 días
    $stmt = $db->prepare("
        SELECT * FROM estados_animo
        WHERE usuario_id = ?
        AND fecha >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        ORDER BY fecha DESC
    ");
    $stmt->execute([$id]);
    $historial = $stmt->fetchAll();

    // Estadísticas por estado
    $stmt = $db->prepare("
        SELECT estado, COUNT(*) as total
        FROM estados_animo
        WHERE usuario_id = ?
        AND fecha >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        GROUP BY estado
        ORDER BY total DESC
    ");
    $stmt->execute([$id]);
    $estadisticas = $stmt->fetchAll();

    // Estado de hoy
    $stmt = $db->prepare("
        SELECT * FROM estados_animo
        WHERE usuario_id = ? AND fecha = CURDATE()
    ");
    $stmt->execute([$id]);
    $hoy = $stmt->fetch();

    // Racha de registro de mood
    $stmt = $db->prepare("
        SELECT DISTINCT fecha FROM estados_animo
        WHERE usuario_id = ?
        ORDER BY fecha DESC LIMIT 30
    ");
    $stmt->execute([$id]);
    $fechas = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $racha  = 0;
    $fecha  = new DateTime();
    foreach ($fechas as $f) {
        if ($fecha->diff(new DateTime($f))->days == $racha) $racha++;
        else break;
    }

    echo json_encode([
        'historial'    => $historial,
        'estadisticas' => $estadisticas,
        'hoy'          => $hoy ?: null,
        'racha'        => $racha
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>