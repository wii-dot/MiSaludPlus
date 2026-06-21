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
if (empty($datos['password_actual']) || empty($datos['password_nueva'])) {
    echo json_encode(['error' => 'Datos incompletos']); exit;
}
if (strlen($datos['password_nueva']) < 6) {
    echo json_encode(['error' => 'La contraseña debe tener mínimo 6 caracteres']); exit;
}

try {
    $db   = conectarDB();
    $stmt = $db->prepare("SELECT password FROM usuarios WHERE id=?");
    $stmt->execute([$usuario['id']]);
    $user = $stmt->fetch();

    if (!password_verify($datos['password_actual'], $user['password'])) {
        echo json_encode(['error' => 'La contraseña actual es incorrecta']); exit;
    }

    $hash = password_hash($datos['password_nueva'], PASSWORD_BCRYPT);
    $stmt = $db->prepare("UPDATE usuarios SET password=? WHERE id=?");
    $stmt->execute([$hash, $usuario['id']]);

    echo json_encode(['mensaje' => 'Contraseña actualizada correctamente']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>