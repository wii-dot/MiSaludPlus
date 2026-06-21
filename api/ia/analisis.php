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

    // ── Datos del usuario ──────────────────────────────
    $stmt = $db->prepare("
        SELECT nombre, peso, altura, edad, objetivo, nivel_actividad
        FROM usuarios WHERE id = ?
    ");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    // ── Hábitos esta semana ────────────────────────────
    $stmt = $db->prepare("
        SELECT c.nombre as categoria, COUNT(*) as total,
               h.fecha
        FROM habitos h
        JOIN categorias c ON c.id = h.categoria_id
        WHERE h.usuario_id = ?
        AND h.fecha >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY c.nombre, h.fecha
        ORDER BY h.fecha DESC
    ");
    $stmt->execute([$id]);
    $habitosSemana = $stmt->fetchAll();

    // ── Hábitos semana anterior ────────────────────────
    $stmt = $db->prepare("
        SELECT c.nombre as categoria, COUNT(*) as total
        FROM habitos h
        JOIN categorias c ON c.id = h.categoria_id
        WHERE h.usuario_id = ?
        AND h.fecha >= DATE_SUB(CURDATE(), INTERVAL 14 DAY)
        AND h.fecha < DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY c.nombre
    ");
    $stmt->execute([$id]);
    $habitosAntSemana = $stmt->fetchAll();

    // ── Totales por categoría esta semana ──────────────
    $stmt = $db->prepare("
        SELECT c.nombre as categoria, COUNT(*) as total
        FROM habitos h
        JOIN categorias c ON c.id = h.categoria_id
        WHERE h.usuario_id = ?
        AND h.fecha >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY c.nombre
    ");
    $stmt->execute([$id]);
    $totalesSemana = [];
    foreach ($stmt->fetchAll() as $r) {
        $totalesSemana[$r['categoria']] = (int)$r['total'];
    }

    // ── Totales semana anterior ────────────────────────
    $totalesAnterior = [];
    foreach ($habitosAntSemana as $r) {
        $totalesAnterior[$r['categoria']] = (int)$r['total'];
    }

    // ── Racha actual ───────────────────────────────────
    $stmt = $db->prepare("
        SELECT DISTINCT fecha FROM habitos
        WHERE usuario_id = ?
        ORDER BY fecha DESC LIMIT 60
    ");
    $stmt->execute([$id]);
    $fechas = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $racha  = 0;
    $hoy    = new DateTime();
    foreach ($fechas as $f) {
        if ($hoy->diff(new DateTime($f))->days == $racha) $racha++;
        else break;
    }

    // ── Días activos esta semana ───────────────────────
    $stmt = $db->prepare("
        SELECT COUNT(DISTINCT fecha) as dias
        FROM habitos
        WHERE usuario_id = ?
        AND fecha >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    ");
    $stmt->execute([$id]);
    $diasActivos = (int)$stmt->fetch()['dias'];

    // ── Estado de ánimo de la semana ───────────────────
    $stmt = $db->prepare("
        SELECT estado, COUNT(*) as total
        FROM estados_animo
        WHERE usuario_id = ?
        AND fecha >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY estado
        ORDER BY total DESC
    ");
    $stmt->execute([$id]);
    $moodSemana = $stmt->fetchAll();
    $moodPrincipal = $moodSemana[0]['estado'] ?? null;

    // ── Total hábitos histórico ────────────────────────
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM habitos WHERE usuario_id = ?");
    $stmt->execute([$id]);
    $totalHistorico = (int)$stmt->fetch()['total'];

    // ── Puntos totales ─────────────────────────────────
    $stmt = $db->prepare("SELECT COALESCE(SUM(cantidad),0) as total FROM puntos WHERE usuario_id = ?");
    $stmt->execute([$id]);
    $puntos = (int)$stmt->fetch()['total'];

    // ── Construir contexto para la IA ─────────────────
    $agua     = $totalesSemana['Hidratación'] ?? 0;
    $ejercicio= $totalesSemana['Ejercicio']   ?? 0;
    $sueno    = $totalesSemana['Descanso']    ?? 0;
    $comida   = $totalesSemana['Alimentación']?? 0;

    $aguaAnt  = $totalesAnterior['Hidratación'] ?? 0;
    $ejAnt    = $totalesAnterior['Ejercicio']   ?? 0;
    $suenoAnt = $totalesAnterior['Descanso']    ?? 0;

    // Calcular tendencias
    $tendAgua  = $aguaAnt  > 0 ? round(($agua-$aguaAnt)/$aguaAnt*100)   : 0;
    $tendEj    = $ejAnt    > 0 ? round(($ejercicio-$ejAnt)/$ejAnt*100)  : 0;
    $tendSueno = $suenoAnt > 0 ? round(($sueno-$suenoAnt)/$suenoAnt*100): 0;

    $contexto = "
Eres un asistente de salud personal para el usuario {$user['nombre']}.
Analiza sus datos de la última semana y genera exactamente 4 recomendaciones
personalizadas, específicas y motivadoras en español.

DATOS DEL USUARIO:
- Nombre: {$user['nombre']}
- Objetivo: {$user['objetivo']}
- Nivel de actividad: {$user['nivel_actividad']}
- Racha actual: {$racha} días consecutivos
- Días activos esta semana: {$diasActivos}/7
- Total hábitos histórico: {$totalHistorico}
- Puntos acumulados: {$puntos}

HÁBITOS ESTA SEMANA vs SEMANA ANTERIOR:
- Hidratación: {$agua} registros (antes: {$aguaAnt}, tendencia: {$tendAgua}%)
- Ejercicio: {$ejercicio} registros (antes: {$ejAnt}, tendencia: {$tendEj}%)
- Descanso/Sueño: {$sueno} registros (antes: {$suenoAnt}, tendencia: {$tendSueno}%)
- Alimentación: {$comida} registros

ESTADO DE ÁNIMO PREDOMINANTE: " . ($moodPrincipal ?? 'no registrado') . "

INSTRUCCIONES:
Genera exactamente 4 análisis/recomendaciones. Responde SOLO con JSON válido,
sin texto adicional, sin markdown, sin bloques de código. El formato debe ser:
{
  \"analisis\": [
    {
      \"tipo\": \"hidratacion|ejercicio|sueno|alimentacion|general|logro|advertencia\",
      \"icono\": \"emoji relevante\",
      \"titulo\": \"título corto máximo 8 palabras\",
      \"mensaje\": \"mensaje personalizado de 1-2 oraciones con datos específicos\",
      \"positivo\": true|false,
      \"accion\": \"acción concreta que puede tomar hoy\"
    }
  ]
}
";

    // ── Llamar a la API de Anthropic ───────────────────
    $payload = json_encode([
        'model'      => 'claude-sonnet-4-20250514',
        'max_tokens' => 1000,
        'messages'   => [
            ['role' => 'user', 'content' => $contexto]
        ]
    ]);

    $ch = curl_init('https://api.anthropic.com/v1/messages');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'x-api-key: ' . getenv('ANTHROPIC_API_KEY'),
            'anthropic-version: 2023-06-01'
        ],
        CURLOPT_TIMEOUT        => 30,
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        // Si falla la API, generar análisis local como fallback
        echo json_encode([
            'analisis'    => generarAnalisisLocal($agua, $ejercicio, $sueno, $racha, $diasActivos, $tendAgua, $tendEj, $moodPrincipal),
            'fuente'      => 'local',
            'datos'       => [
                'agua'       => $agua,
                'ejercicio'  => $ejercicio,
                'sueno'      => $sueno,
                'racha'      => $racha,
                'diasActivos'=> $diasActivos,
                'tendAgua'   => $tendAgua,
                'tendEj'     => $tendEj,
            ]
        ]);
        exit;
    }

    $respData = json_decode($response, true);
    $texto    = $respData['content'][0]['text'] ?? '';

    // Limpiar posibles bloques de código markdown
    $texto = preg_replace('/```json\s*/i', '', $texto);
    $texto = preg_replace('/```\s*/i', '', $texto);
    $texto = trim($texto);

    $analisisIA = json_decode($texto, true);

    if (!$analisisIA || !isset($analisisIA['analisis'])) {
        // Fallback si el JSON no es válido
        echo json_encode([
            'analisis' => generarAnalisisLocal($agua, $ejercicio, $sueno, $racha, $diasActivos, $tendAgua, $tendEj, $moodPrincipal),
            'fuente'   => 'local'
        ]);
        exit;
    }

    // Guardar análisis en BD
    $stmt = $db->prepare("DELETE FROM analisis_ia WHERE usuario_id=? AND fecha=CURDATE()");
    $stmt->execute([$id]);

    foreach ($analisisIA['analisis'] as $a) {
        $stmt = $db->prepare("
            INSERT INTO analisis_ia (usuario_id, tipo, mensaje, icono, positivo, fecha)
            VALUES (?,?,?,?,?,CURDATE())
        ");
        $stmt->execute([
            $id,
            $a['tipo']     ?? 'general',
            $a['titulo'].': '.$a['mensaje'],
            $a['icono']    ?? '💡',
            ($a['positivo'] ?? true) ? 1 : 0
        ]);
    }

    // Actualizar último análisis
    $stmt = $db->prepare("UPDATE usuarios SET ultimo_analisis_ia=CURDATE() WHERE id=?");
    $stmt->execute([$id]);

    echo json_encode([
        'analisis'    => $analisisIA['analisis'],
        'fuente'      => 'ia',
        'datos'       => [
            'agua'       => $agua,
            'ejercicio'  => $ejercicio,
            'sueno'      => $sueno,
            'racha'      => $racha,
            'diasActivos'=> $diasActivos,
            'tendAgua'   => $tendAgua,
            'tendEj'     => $tendEj,
            'mood'       => $moodPrincipal
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

// ── Análisis local como fallback ──────────────────────
function generarAnalisisLocal($agua, $ej, $sueno, $racha, $diasActivos, $tendAgua, $tendEj, $mood) {
    $lista = [];

    // Hidratación
    if ($agua < 5) {
        $lista[] = ['tipo'=>'hidratacion','icono'=>'💧',
            'titulo'=>'Mejora tu hidratación',
            'mensaje'=>"Solo llevas {$agua} registros de agua esta semana. Lo ideal es tomar agua varias veces al día.",
            'positivo'=>false,'accion'=>'Toma un vaso de agua ahora mismo'];
    } else {
        $diff = $tendAgua > 0 ? "aumentó un {$tendAgua}%" : ($tendAgua < 0 ? "bajó un ".abs($tendAgua)."%" : "se mantuvo igual");
        $lista[] = ['tipo'=>'hidratacion','icono'=>'💧',
            'titulo'=>'Tu hidratación mejoró',
            'mensaje'=>"Llevas {$agua} registros de agua. Tu hidratación {$diff} respecto a la semana pasada.",
            'positivo'=>true,'accion'=>'Sigue manteniendo este ritmo de hidratación'];
    }

    // Ejercicio
    if ($ej < 3) {
        $lista[] = ['tipo'=>'ejercicio','icono'=>'🏃',
            'titulo'=>'Te recomiendo caminar hoy',
            'mensaje'=>"Solo llevas {$ej} sesiones de ejercicio esta semana. Tu cuerpo necesita movimiento.",
            'positivo'=>false,'accion'=>'Sal a caminar 30 minutos esta tarde'];
    } else {
        $lista[] = ['tipo'=>'ejercicio','icono'=>'🏃',
            'titulo'=>'¡Excelente actividad física!',
            'mensaje'=>"Llevas {$ej} sesiones de ejercicio esta semana. ¡Estás muy activo!",
            'positivo'=>true,'accion'=>'Mantén la constancia para el resto de la semana'];
    }

    // Sueño
    if ($sueno < 3) {
        $lista[] = ['tipo'=>'sueno','icono'=>'😴',
            'titulo'=>'Has dormido poco esta semana',
            'mensaje'=>"Solo {$sueno} registros de descanso. Un sueño insuficiente afecta tu rendimiento y salud.",
            'positivo'=>false,'accion'=>'Esta noche acuéstate antes de las 10pm'];
    } else {
        $lista[] = ['tipo'=>'sueno','icono'=>'😴',
            'titulo'=>'Buen descanso esta semana',
            'mensaje'=>"Llevas {$sueno} registros de sueño. ¡Tu descanso va por buen camino!",
            'positivo'=>true,'accion'=>'Mantén un horario regular de sueño'];
    }

    // Racha
    if ($racha >= 7) {
        $lista[] = ['tipo'=>'logro','icono'=>'🔥',
            'titulo'=>"¡Racha épica de {$racha} días!",
            'mensaje'=>"Llevas {$racha} días consecutivos registrando hábitos. ¡Estás en tu mejor momento!",
            'positivo'=>true,'accion'=>'Registra al menos un hábito hoy para seguir la racha'];
    } elseif ($racha >= 3) {
        $lista[] = ['tipo'=>'general','icono'=>'⭐',
            'titulo'=>"Racha de {$racha} días activa",
            'mensaje'=>"¡Vas muy bien! No rompas tu racha de {$racha} días. Cada registro cuenta.",
            'positivo'=>true,'accion'=>'Registra un hábito antes de que termine el día'];
    } else {
        $lista[] = ['tipo'=>'general','icono'=>'💪',
            'titulo'=>'¡Empieza tu racha hoy!',
            'mensaje'=>"Llevas {$diasActivos} días activos esta semana. Construye una racha registrando hoy.",
            'positivo'=>false,'accion'=>'Registra cualquier hábito ahora para comenzar'];
    }

    return $lista;
}
?>