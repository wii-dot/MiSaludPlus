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
if (empty($datos['publicacion_id'])) { echo json_encode(['error' => 'ID requerido']); exit; }

try {
    $db  = conectarDB();
    $pid = $datos['publicacion_id'];
    $uid = $usuario['id'];

    // Verificar si ya dio like
    $stmt = $db->prepare("SELECT id FROM publicaciones_likes WHERE publicacion_id=? AND usuario_id=?");
    $stmt->execute([$pid, $uid]);
    $existe = $stmt->fetch();

    if ($existe) {
        // Quitar like
        $db->prepare("DELETE FROM publicaciones_likes WHERE publicacion_id=? AND usuario_id=?")
           ->execute([$pid, $uid]);
        $db->prepare("UPDATE publicaciones SET likes = likes - 1 WHERE id=?")
           ->execute([$pid]);
        echo json_encode(['mensaje' => 'Like removido']);
    } else {
        // Dar like
        $db->prepare("INSERT INTO publicaciones_likes (publicacion_id, usuario_id) VALUES (?,?)")
           ->execute([$pid, $uid]);
        $db->prepare("UPDATE publicaciones SET likes = likes + 1 WHERE id=?")
           ->execute([$pid]);
        echo json_encode(['mensaje' => 'Like agregado']);
    }
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>