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
    $stmt = $db->prepare("SELECT id,nombre,email,peso,altura,edad,genero,objetivo,nivel_actividad,fecha_registro FROM usuarios WHERE id=?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    // IMC
    $imc = null;
    $clasificacionImc = null;
    if ($user['peso'] && $user['altura']) {
        $alturaM = $user['altura'] / 100;
        $imc     = round($user['peso'] / ($alturaM * $alturaM), 1);
        if ($imc < 18.5)     $clasificacionImc = ['label'=>'Bajo peso',    'color'=>'#3b82f6'];
        elseif ($imc < 25)   $clasificacionImc = ['label'=>'Peso normal',  'color'=>'#10b981'];
        elseif ($imc < 30)   $clasificacionImc = ['label'=>'Sobrepeso',    'color'=>'#f59e0b'];
        else                  $clasificacionImc = ['label'=>'Obesidad',     'color'=>'#ef4444'];
    }

    // Calorías basales (Harris-Benedict)
    $calorias = null;
    if ($user['peso'] && $user['altura'] && $user['edad'] && $user['genero']) {
        $bmr = $user['genero'] === 'masculino'
            ? 88.362 + (13.397 * $user['peso']) + (4.799 * $user['altura']) - (5.677 * $user['edad'])
            : 447.593 + (9.247 * $user['peso']) + (3.098 * $user['altura']) - (4.330 * $user['edad']);
        $factores = ['sedentario'=>1.2,'ligero'=>1.375,'moderado'=>1.55,'activo'=>1.725,'muy_activo'=>1.9];
        $factor   = $factores[$user['nivel_actividad']] ?? 1.55;
        $calorias = round($bmr * $factor);
    }

    // Historial de peso
    $stmt = $db->prepare("SELECT * FROM historial_peso WHERE usuario_id=? ORDER BY fecha DESC LIMIT 12");
    $stmt->execute([$id]);
    $historialPeso = $stmt->fetchAll();

    // Objetivos
    $stmt = $db->prepare("SELECT * FROM objetivos_salud WHERE usuario_id=? AND activo=1");
    $stmt->execute([$id]);
    $objetivos = $stmt->fetchAll();

    // Estadísticas generales
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM habitos WHERE usuario_id=?");
    $stmt->execute([$id]);
    $totalHabitos = (int)$stmt->fetch()['total'];

    $stmt = $db->prepare("SELECT COALESCE(SUM(cantidad),0) as total FROM puntos WHERE usuario_id=?");
    $stmt->execute([$id]);
    $puntos = (int)$stmt->fetch()['total'];

    $stmt = $db->prepare("SELECT COUNT(*) as total FROM usuario_insignias WHERE usuario_id=?");
    $stmt->execute([$id]);
    $insignias = (int)$stmt->fetch()['total'];

    echo json_encode([
        'usuario'         => $user,
        'imc'             => $imc,
        'clasificacionImc'=> $clasificacionImc,
        'calorias'        => $calorias,
        'historialPeso'   => $historialPeso,
        'objetivos'       => $objetivos,
        'stats'           => [
            'totalHabitos' => $totalHabitos,
            'puntos'       => $puntos,
            'insignias'    => $insignias,
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>