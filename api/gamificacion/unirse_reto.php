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
if (empty($datos['reto_id'])) { echo json_encode(['error' => 'Reto requerido']); exit; }

try {
    $db   = conectarDB();
    $id   = $usuario['id'];
    $retoId = $datos['reto_id'];

    $stmt = $db->prepare("SELECT * FROM retos WHERE id=?");
    $stmt->execute([$retoId]);
    $reto = $stmt->fetch();
    if (!$reto) { echo json_encode(['error' => 'Reto no encontrado']); exit; }

    $inicio = date('Y-m-d');
    $fin    = date('Y-m-d', strtotime("+{$reto['dias']} days"));

    $stmt = $db->prepare("INSERT INTO usuario_retos (usuario_id, reto_id, fecha_inicio, fecha_fin) VALUES (?,?,?,?)");
    $stmt->execute([$id, $retoId, $inicio, $fin]);

    echo json_encode(['mensaje' => "¡Te uniste al reto: {$reto['titulo']}!"]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>