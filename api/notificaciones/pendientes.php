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

$canal = $_GET['canal'] ?? 'navegador';
if (!in_array($canal, ['navegador', 'email', 'push'], true)) {
    $canal = 'navegador';
}

try {
    $db = conectarDB();
    ensureNotificacionesTables($db);
    sembrarRecordatoriosPorDefecto($db, (int) $usuario['id']);

    $pendientes = recordatoriosPendientes($db, (int) $usuario['id'], $canal);

    echo json_encode(['pendientes' => $pendientes]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
