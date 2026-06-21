<?php
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../../config/database.php';
require_once '../../config/jwt.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);

if (empty($datos['email']) || empty($datos['password'])) {
    echo json_encode(['error' => 'Email y contraseña son obligatorios']);
    exit;
}

try {
    $db = conectarDB();

    $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = ? AND activo = 1");
    $stmt->execute([trim($datos['email'])]);
    $usuario = $stmt->fetch();

    if (!$usuario || !password_verify($datos['password'], $usuario['password'])) {
        echo json_encode(['error' => 'Credenciales incorrectas']);
        exit;
    }

    $token = generarToken($usuario['id'], $usuario['email']);

    echo json_encode([
        'mensaje' => 'Login exitoso',
        'token'   => $token,
        'usuario' => [
            'id'     => $usuario['id'],
            'nombre' => $usuario['nombre'],
            'email'  => $usuario['email']
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>