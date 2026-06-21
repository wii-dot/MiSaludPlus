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

    // Puntos totales
    $stmt = $db->prepare("SELECT COALESCE(SUM(cantidad),0) as total FROM puntos WHERE usuario_id=?");
    $stmt->execute([$id]);
    $puntosTotal = (int)$stmt->fetch()['total'];

    // Nivel actual
    $stmt = $db->prepare("SELECT * FROM niveles WHERE puntos_minimos <= ? ORDER BY puntos_minimos DESC LIMIT 1");
    $stmt->execute([$puntosTotal]);
    $nivelActual = $stmt->fetch();

    // Nivel siguiente
    $stmt = $db->prepare("SELECT * FROM niveles WHERE puntos_minimos > ? ORDER BY puntos_minimos ASC LIMIT 1");
    $stmt->execute([$puntosTotal]);
    $nivelSig = $stmt->fetch();

    // Insignias obtenidas
    $stmt = $db->prepare("
        SELECT i.*, ui.fecha as fecha_obtenida
        FROM usuario_insignias ui
        JOIN insignias i ON ui.insignia_id = i.id
        WHERE ui.usuario_id = ?
        ORDER BY ui.fecha DESC
    ");
    $stmt->execute([$id]);
    $insigniasObtenidas = $stmt->fetchAll();

    // Todas las insignias
    $stmt = $db->query("SELECT * FROM insignias ORDER BY tipo, puntos_requeridos");
    $todasInsignias = $stmt->fetchAll();

    // Historial de puntos (últimos 10)
    $stmt = $db->prepare("SELECT * FROM puntos WHERE usuario_id=? ORDER BY fecha DESC LIMIT 10");
    $stmt->execute([$id]);
    $historial = $stmt->fetchAll();

    // Retos activos del usuario
    $stmt = $db->prepare("
        SELECT ur.*, r.titulo, r.descripcion, r.dias, r.icono, r.puntos_recompensa
        FROM usuario_retos ur
        JOIN retos r ON ur.reto_id = r.id
        WHERE ur.usuario_id = ? AND ur.completado = 0
        ORDER BY ur.fecha_inicio DESC
    ");
    $stmt->execute([$id]);
    $retosActivos = $stmt->fetchAll();

    // Retos disponibles
    $stmt = $db->prepare("
        SELECT r.* FROM retos r
        WHERE r.activo = 1
        AND r.id NOT IN (
            SELECT reto_id FROM usuario_retos WHERE usuario_id = ? AND completado = 0
        )
    ");
    $stmt->execute([$id]);
    $retosDisponibles = $stmt->fetchAll();

    // Ranking top 5
    $stmt = $db->prepare("
        SELECT u.nombre, COALESCE(SUM(p.cantidad),0) as puntos
        FROM usuarios u
        LEFT JOIN puntos p ON p.usuario_id = u.id
        GROUP BY u.id, u.nombre
        ORDER BY puntos DESC
        LIMIT 5
    ");
    $stmt->execute();
    $ranking = $stmt->fetchAll();

    echo json_encode([
        'puntosTotal'       => $puntosTotal,
        'nivelActual'       => $nivelActual,
        'nivelSiguiente'    => $nivelSig,
        'insigniasObtenidas'=> $insigniasObtenidas,
        'todasInsignias'    => $todasInsignias,
        'historial'         => $historial,
        'retosActivos'      => $retosActivos,
        'retosDisponibles'  => $retosDisponibles,
        'ranking'           => $ranking,
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>