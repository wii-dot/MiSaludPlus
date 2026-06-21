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
if (empty($datos['password'])) {
    echo json_encode(['error' => 'Contraseña requerida']); exit;
}

try {
    $db   = conectarDB();
    $stmt = $db->prepare("SELECT password FROM usuarios WHERE id=?");
    $stmt->execute([$usuario['id']]);
    $user = $stmt->fetch();

    if (!password_verify($datos['password'], $user['password'])) {
        echo json_encode(['error' => 'Contraseña incorrecta']); exit;
    }

    $db->prepare("DELETE FROM usuarios WHERE id=?")->execute([$usuario['id']]);
    echo json_encode(['mensaje' => 'Cuenta eliminada correctamente']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>