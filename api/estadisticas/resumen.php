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

$dias = isset($_GET['dias']) ? (int)$_GET['dias'] : 7;
if ($dias > 90) $dias = 90;

try {
    $db = conectarDB();
    $id = $usuario['id'];

    // Hábitos por día en el período
    $stmt = $db->prepare("
        SELECT fecha, COUNT(*) as total
        FROM habitos
        WHERE usuario_id = ?
        AND fecha >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
        GROUP BY fecha
        ORDER BY fecha DESC
    ");
    $stmt->execute([$id, $dias]);
    $porDia = $stmt->fetchAll();

    // Hábitos por categoría en el período
    $stmt = $db->prepare("
        SELECT c.nombre, c.color, COUNT(h.id) as total
        FROM categorias c
        LEFT JOIN habitos h ON h.categoria_id = c.id
            AND h.usuario_id = ?
            AND h.fecha >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
        GROUP BY c.id, c.nombre, c.color
        ORDER BY total DESC
    ");
    $stmt->execute([$id, $dias]);
    $porCategoria = $stmt->fetchAll();

    // Detalle por categoría por día
    $stmt = $db->prepare("
        SELECT h.fecha, c.nombre as categoria, COUNT(*) as total
        FROM habitos h
        JOIN categorias c ON h.categoria_id = c.id
        WHERE h.usuario_id = ?
        AND h.fecha >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
        GROUP BY h.fecha, c.nombre
        ORDER BY h.fecha DESC
    ");
    $stmt->execute([$id, $dias]);
    $detalle = $stmt->fetchAll();

    // Días con hábitos
    $diasConH = count($porDia);

    // Total del período
    $totalPeriodo = array_sum(array_column($porDia, 'total'));

    echo json_encode([
        'porDia'       => $porDia,
        'porCategoria' => $porCategoria,
        'detalle'      => $detalle,
        'diasConH'     => $diasConH,
        'totalPeriodo' => $totalPeriodo,
        'periodo'      => $dias
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>