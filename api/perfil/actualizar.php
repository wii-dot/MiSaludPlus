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

try {
    $db = conectarDB();
    $id = $usuario['id'];

    $stmt = $db->prepare("
        UPDATE usuarios SET
            nombre          = ?,
            peso            = ?,
            altura          = ?,
            edad            = ?,
            genero          = ?,
            objetivo        = ?,
            nivel_actividad = ?
        WHERE id = ?
    ");
    $stmt->execute([
        $datos['nombre']          ?? null,
        $datos['peso']            ?? null,
        $datos['altura']          ?? null,
        $datos['edad']            ?? null,
        $datos['genero']          ?? null,
        $datos['objetivo']        ?? null,
        $datos['nivel_actividad'] ?? 'moderado',
        $id
    ]);

    // Guardar nuevo peso en historial si se envió
    if (!empty($datos['peso'])) {
        $stmt = $db->prepare("
            INSERT INTO historial_peso (usuario_id, peso, fecha, nota)
            VALUES (?, ?, CURDATE(), ?)
            ON DUPLICATE KEY UPDATE peso=VALUES(peso), nota=VALUES(nota)
        ");
        $stmt->execute([$id, $datos['peso'], $datos['nota_peso'] ?? null]);
    }

    // Actualizar objetivos
    if (!empty($datos['objetivos'])) {
        foreach ($datos['objetivos'] as $tipo => $valor) {
            $unidades = ['agua'=>'litros','ejercicio'=>'minutos','sueno'=>'horas','calorias'=>'kcal','peso'=>'kg'];
            $stmt = $db->prepare("
                INSERT INTO objetivos_salud (usuario_id, tipo, valor_objetivo, unidad)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE valor_objetivo=VALUES(valor_objetivo)
            ");
            $stmt->execute([$id, $tipo, $valor, $unidades[$tipo] ?? '']);
        }
    }

    // Actualizar localStorage con nuevo nombre
    $stmt = $db->prepare("SELECT nombre,email FROM usuarios WHERE id=?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    echo json_encode(['mensaje' => 'Perfil actualizado correctamente', 'usuario' => $user]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>