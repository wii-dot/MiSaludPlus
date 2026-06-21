<?php
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../../config/database.php';
require_once '../../config/jwt.php';
require_once '../../includes/notificaciones_schema.php';

$headers = getallheaders();
$token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;
$usuario = verificarToken($token);

if (!$usuario) {
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);
$sub = $datos['subscription'] ?? null;

if (!$sub || empty($sub['endpoint']) || empty($sub['keys']['p256dh']) || empty($sub['keys']['auth'])) {
    echo json_encode(['error' => 'Suscripción push inválida']);
    exit;
}

try {
    $db = conectarDB();
    ensureNotificacionesTables($db);

    $stmt = $db->prepare("
        INSERT INTO push_subscriptions (usuario_id, endpoint, p256dh, auth)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE usuario_id = VALUES(usuario_id), p256dh = VALUES(p256dh), auth = VALUES(auth)
    ");
    $stmt->execute([
        $usuario['id'],
        $sub['endpoint'],
        $sub['keys']['p256dh'],
        $sub['keys']['auth'],
    ]);

    $db->prepare("
        INSERT INTO preferencias_notificacion (usuario_id, nav_navegador, nav_email, nav_push)
        VALUES (?, 1, 0, 1)
        ON DUPLICATE KEY UPDATE nav_push = 1
    ")->execute([$usuario['id']]);

    echo json_encode(['mensaje' => 'Suscripción push guardada']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
