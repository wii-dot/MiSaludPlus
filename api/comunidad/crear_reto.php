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
if (empty($datos['titulo'])) { echo json_encode(['error' => 'Título requerido']); exit; }

try {
    $db   = conectarDB();
    $stmt = $db->prepare("
        INSERT INTO retos_sociales
        (creador_id, titulo, descripcion, tipo, meta, fecha_inicio, fecha_fin, puntos_recompensa, icono)
        VALUES (?,?,?,?,?,?,?,?,?)
    ");
    $stmt->execute([
        $usuario['id'],
        $datos['titulo'],
        $datos['descripcion']       ?? null,
        $datos['tipo']              ?? 'habitos',
        $datos['meta']              ?? 7,
        $datos['fecha_inicio']      ?? date('Y-m-d'),
        $datos['fecha_fin']         ?? date('Y-m-d', strtotime('+7 days')),
        $datos['puntos_recompensa'] ?? 100,
        $datos['icono']             ?? '🏆',
    ]);

    // El creador se une automáticamente
    $retoId = $db->lastInsertId();
    $stmt2  = $db->prepare("
        INSERT INTO retos_sociales_participantes (reto_id, usuario_id)
        VALUES (?,?)
    ");
    $stmt2->execute([$retoId, $usuario['id']]);

    echo json_encode(['mensaje' => 'Reto creado exitosamente']);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>