<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../../config/database.php';
require_once '../../config/jwt.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);

// Validar campos
if (empty($datos['nombre']) || empty($datos['email']) || empty($datos['password'])) {
    echo json_encode(['error' => 'Todos los campos son obligatorios']);
    exit;
}

$nombre   = trim($datos['nombre']);
$email    = trim($datos['email']);
$password = $datos['password'];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['error' => 'Email no válido']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['error' => 'La contraseña debe tener al menos 6 caracteres']);
    exit;
}

try {
    $db = conectarDB();

    // Verificar si el email ya existe
    $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        echo json_encode(['error' => 'Este email ya está registrado']);
        exit;
    }

    // Insertar usuario
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $db->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$nombre, $email, $hash]);

    $id = $db->lastInsertId();
    $token = generarToken($id, $email);

    echo json_encode([
        'mensaje' => 'Usuario registrado exitosamente',
        'token'   => $token,
        'usuario' => ['id' => $id, 'nombre' => $nombre, 'email' => $email]
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => 'Error del servidor: ' . $e->getMessage()]);
}
?>