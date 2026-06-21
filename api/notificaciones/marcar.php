<?php
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);
$canal = $datos['canal'] ?? 'navegador';

if (empty($datos['recordatorio_id']) || !in_array($canal, ['navegador', 'email', 'push'], true)) {
    echo json_encode(['error' => 'Datos inválidos']);
    exit;
}

try {
    $db = conectarDB();
    ensureNotificacionesTables($db);

    $stmt = $db->prepare('SELECT id FROM recordatorios WHERE id = ? AND usuario_id = ?');
    $stmt->execute([(int) $datos['recordatorio_id'], $usuario['id']]);
    if (!$stmt->fetch()) {
        echo json_encode(['error' => 'Recordatorio no encontrado']);
        exit;
    }

    marcarNotificacionEnviada($db, (int) $usuario['id'], (int) $datos['recordatorio_id'], $canal);
    echo json_encode(['mensaje' => 'Marcado como enviado']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
