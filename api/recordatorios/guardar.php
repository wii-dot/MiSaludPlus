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
    $db = conectarDB();

    // Si viene id, actualizar activo
    if (!empty($datos['id'])) {
        $stmt = $db->prepare("UPDATE recordatorios SET activo=? WHERE id=? AND usuario_id=?");
        $stmt->execute([$datos['activo']?1:0, $datos['id'], $id]);
        echo json_encode(['mensaje' => 'Recordatorio actualizado']);
        exit;
    }

    // Validar campos
    if (empty($datos['mensaje']) || empty($datos['hora'])) {
        echo json_encode(['error' => 'Mensaje y hora son requeridos']); exit;
    }

    $tipo  = $datos['tipo']        ?? 'personalizado';
    $dias  = $datos['dias_semana'] ?? '1,2,3,4,5,6,7';
    $activo= isset($datos['activo']) ? ($datos['activo']?1:0) : 1;

    // Verificar si ya existe uno del mismo tipo para actualizar
    $stmt = $db->prepare("SELECT id FROM recordatorios WHERE usuario_id=? AND tipo=? AND mensaje=?");
    $stmt->execute([$id, $tipo, $datos['mensaje']]);
    $existente = $stmt->fetch();

    if ($existente) {
        $stmt = $db->prepare("UPDATE recordatorios SET hora=?,dias_semana=?,activo=? WHERE id=?");
        $stmt->execute([$datos['hora'], $dias, $activo, $existente['id']]);
    } else {
        $stmt = $db->prepare("
            INSERT INTO recordatorios (usuario_id, tipo, mensaje, hora, dias_semana, activo)
            VALUES (?,?,?,?,?,?)
        ");
        $stmt->execute([$id, $tipo, $datos['mensaje'], $datos['hora'], $dias, $activo]);
    }

    echo json_encode(['mensaje' => 'Recordatorio guardado correctamente']);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>