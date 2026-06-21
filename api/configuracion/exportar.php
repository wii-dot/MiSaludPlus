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

    $stmt = $db->prepare("SELECT nombre,email,edad,peso,altura,genero,objetivo,nivel_actividad,fecha_registro FROM usuarios WHERE id=?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    $stmt = $db->prepare("SELECT h.*,c.nombre as categoria FROM habitos h JOIN categorias c ON c.id=h.categoria_id WHERE h.usuario_id=? ORDER BY h.fecha DESC");
    $stmt->execute([$id]);
    $habitos = $stmt->fetchAll();

    $stmt = $db->prepare("SELECT * FROM estados_animo WHERE usuario_id=? ORDER BY fecha DESC");
    $stmt->execute([$id]);
    $mood = $stmt->fetchAll();

    $stmt = $db->prepare("SELECT * FROM historial_peso WHERE usuario_id=? ORDER BY fecha DESC");
    $stmt->execute([$id]);
    $peso = $stmt->fetchAll();

    $stmt = $db->prepare("SELECT COALESCE(SUM(cantidad),0) as total FROM puntos WHERE usuario_id=?");
    $stmt->execute([$id]);
    $puntos = $stmt->fetch()['total'];

    echo json_encode([
        'exportado_en'   => date('Y-m-d H:i:s'),
        'usuario'        => $user,
        'habitos'        => $habitos,
        'estados_animo'  => $mood,
        'historial_peso' => $peso,
        'puntos_total'   => $puntos,
        'total_habitos'  => count($habitos),
    ]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>