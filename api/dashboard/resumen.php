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

    // Datos del usuario
    $stmt = $db->prepare("
        SELECT nombre, objetivo, meta_habitos_diarios
        FROM usuarios WHERE id = ?
    ");
    $stmt->execute([$id]);
    $userInfo = $stmt->fetch();
    $nombreUsuario = $userInfo['nombre'];

    // Total hábitos
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM habitos WHERE usuario_id = ?");
    $stmt->execute([$id]);
    $totalHabitos = (int)$stmt->fetch()['total'];

    // Por categoría
    $stmt = $db->prepare("
        SELECT c.nombre, c.color, COUNT(h.id) as total
        FROM categorias c
        LEFT JOIN habitos h ON h.categoria_id = c.id AND h.usuario_id = ?
        GROUP BY c.id, c.nombre, c.color
    ");
    $stmt->execute([$id]);
    $porCategoria = $stmt->fetchAll();

    // Por día últimos 30 días
    $stmt = $db->prepare("
        SELECT fecha, COUNT(*) as total
        FROM habitos
        WHERE usuario_id = ?
        AND fecha >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        GROUP BY fecha
        ORDER BY fecha ASC
    ");
    $stmt->execute([$id]);
    $porDia = $stmt->fetchAll();

    // Racha actual
    $stmt = $db->prepare("
        SELECT DISTINCT fecha FROM habitos
        WHERE usuario_id = ?
        ORDER BY fecha DESC
        LIMIT 60
    ");
    $stmt->execute([$id]);
    $fechas = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $racha  = 0;
    $hoy    = new DateTime();
    foreach ($fechas as $f) {
        $diff = $hoy->diff(new DateTime($f))->days;
        if ($diff == $racha) $racha++;
        else break;
    }

    // Puntos totales
    $stmt = $db->prepare("SELECT COALESCE(SUM(cantidad),0) as total FROM puntos WHERE usuario_id = ?");
    $stmt->execute([$id]);
    $puntosTotal = (int)$stmt->fetch()['total'];

    echo json_encode([
        'nombre'        => $nombreUsuario,
        'usuario'       => $userInfo,
        'totalHabitos'  => $totalHabitos,
        'racha'         => $racha,
        'puntosTotal'   => $puntosTotal,
        'porCategoria'  => $porCategoria,
        'porDia'        => $porDia
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>