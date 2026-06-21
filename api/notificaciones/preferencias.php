<?php
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once '../../config/database.php';
require_once '../../config/jwt.php';
require_once '../../includes/notificaciones_schema.php';
require_once '../../includes/recordatorios_lib.php';

$headers = getallheaders();
$token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;
$usuario = verificarToken($token);

if (!$usuario) {
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

try {
    $db = conectarDB();
    ensureNotificacionesTables($db);
    $uid = (int) $usuario['id'];

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $prefs = obtenerPreferencias($db, $uid);
        echo json_encode([
            'navegador' => (bool) $prefs['nav_navegador'],
            'email'     => (bool) $prefs['nav_email'],
            'push'      => (bool) $prefs['nav_push'],
        ]);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['error' => 'Método no permitido']);
        exit;
    }

    $datos = json_decode(file_get_contents('php://input'), true);
    $prefs = obtenerPreferencias($db, $uid);

    $nav = isset($datos['navegador']) ? (int) (bool) $datos['navegador'] : (int) $prefs['nav_navegador'];
    $email = isset($datos['email']) ? (int) (bool) $datos['email'] : (int) $prefs['nav_email'];
    $push = isset($datos['push']) ? (int) (bool) $datos['push'] : (int) $prefs['nav_push'];

    $stmt = $db->prepare("
        INSERT INTO preferencias_notificacion (usuario_id, nav_navegador, nav_email, nav_push)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE nav_navegador = VALUES(nav_navegador),
            nav_email = VALUES(nav_email), nav_push = VALUES(nav_push)
    ");
    $stmt->execute([$uid, $nav, $email, $push]);

    echo json_encode([
        'mensaje' => 'Preferencias guardadas',
        'navegador' => (bool) $nav,
        'email'     => (bool) $email,
        'push'      => (bool) $push,
    ]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
