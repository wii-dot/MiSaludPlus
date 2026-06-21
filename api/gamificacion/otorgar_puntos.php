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
if (empty($datos['cantidad']) || empty($datos['motivo'])) {
    echo json_encode(['error' => 'Datos incompletos']); exit;
}

try {
    $db = conectarDB();
    $id = $usuario['id'];

    $stmt = $db->prepare("INSERT INTO puntos (usuario_id, cantidad, motivo) VALUES (?,?,?)");
    $stmt->execute([$id, $datos['cantidad'], $datos['motivo']]);

    // Verificar y otorgar insignias automáticamente
    $insigniasNuevas = [];

    // Total puntos
    $stmt = $db->prepare("SELECT COALESCE(SUM(cantidad),0) as total FROM puntos WHERE usuario_id=?");
    $stmt->execute([$id]);
    $puntosTotal = (int)$stmt->fetch()['total'];

    // Total hábitos
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM habitos WHERE usuario_id=?");
    $stmt->execute([$id]);
    $totalHabitos = (int)$stmt->fetch()['total'];

    // Hábitos por categoría
    $stmt = $db->prepare("
        SELECT c.nombre, COUNT(h.id) as total
        FROM habitos h JOIN categorias c ON h.categoria_id = c.id
        WHERE h.usuario_id = ? GROUP BY c.nombre
    ");
    $stmt->execute([$id]);
    $porCategoria = [];
    foreach ($stmt->fetchAll() as $r) $porCategoria[$r['nombre']] = (int)$r['total'];

    // Racha actual
    $stmt = $db->prepare("SELECT DISTINCT fecha FROM habitos WHERE usuario_id=? ORDER BY fecha DESC LIMIT 30");
    $stmt->execute([$id]);
    $fechas = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $racha  = 0;
    $hoy    = new DateTime();
    foreach ($fechas as $f) {
        if ($hoy->diff(new DateTime($f))->days == $racha) $racha++;
        else break;
    }

    // Función para otorgar insignia
    function otorgarInsignia($db, $usuario_id, $codigo, &$nuevas) {
        $stmt = $db->prepare("SELECT id FROM insignias WHERE codigo=?");
        $stmt->execute([$codigo]);
        $ins = $stmt->fetch();
        if (!$ins) return;
        $stmt2 = $db->prepare("SELECT id FROM usuario_insignias WHERE usuario_id=? AND insignia_id=?");
        $stmt2->execute([$usuario_id, $ins['id']]);
        if (!$stmt2->fetch()) {
            $db->prepare("INSERT IGNORE INTO usuario_insignias (usuario_id, insignia_id) VALUES (?,?)")
               ->execute([$usuario_id, $ins['id']]);
            $nuevas[] = $codigo;
        }
    }

    if ($totalHabitos >= 1)   otorgarInsignia($db, $id, 'primer_habito', $insigniasNuevas);
    if ($totalHabitos >= 50)  otorgarInsignia($db, $id, 'total_50', $insigniasNuevas);
    if ($totalHabitos >= 100) otorgarInsignia($db, $id, 'total_100', $insigniasNuevas);
    if ($racha >= 3)  otorgarInsignia($db, $id, 'racha_3', $insigniasNuevas);
    if ($racha >= 7)  otorgarInsignia($db, $id, 'racha_7', $insigniasNuevas);
    if ($racha >= 30) otorgarInsignia($db, $id, 'racha_30', $insigniasNuevas);
    if ($puntosTotal >= 500)  otorgarInsignia($db, $id, 'puntos_500', $insigniasNuevas);
    if ($puntosTotal >= 1000) otorgarInsignia($db, $id, 'puntos_1000', $insigniasNuevas);
    if (($porCategoria['Hidratación'] ?? 0) >= 10) otorgarInsignia($db, $id, 'hydration_10', $insigniasNuevas);
    if (($porCategoria['Ejercicio']   ?? 0) >= 10) otorgarInsignia($db, $id, 'ejercicio_10', $insigniasNuevas);

    echo json_encode([
        'ok'              => true,
        'puntosTotal'     => $puntosTotal,
        'insigniasNuevas' => $insigniasNuevas
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>