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

$datos = json_decode(file_get_contents('php://input'), true);
$id    = $usuario['id'];

try {
    $db   = conectarDB();
    $stmt = $db->prepare("
        INSERT INTO sesiones_pomodoro
        (usuario_id, tipo, duracion_minutos, completada, materia, fecha, hora_inicio, hora_fin)
        VALUES (?,?,?,?,?,?,?,?)
    ");
    $stmt->execute([
        $id,
        $datos['tipo']             ?? 'trabajo',
        $datos['duracion_minutos'] ?? 25,
        $datos['completada']       ? 1 : 0,
        $datos['materia']          ?? null,
        $datos['fecha']            ?? date('Y-m-d'),
        $datos['hora_inicio']      ?? null,
        $datos['hora_fin']         ?? null,
    ]);
    echo json_encode(['mensaje' => 'Sesión guardada']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>