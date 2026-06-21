<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../../config/database.php';
require_once '../../config/jwt.php';

// Verificar token via GET o header
$token = $_GET['token'] ?? null;
if (!$token) {
    $headers = getallheaders();
    $token   = isset($headers['Authorization'])
        ? str_replace('Bearer ', '', $headers['Authorization'])
        : null;
}
$usuario = verificarToken($token);
if (!$usuario) {
    http_response_code(401);
    die('No autorizado');
}

$tipo   = $_GET['tipo']   ?? 'general';
$periodo= intval($_GET['periodo'] ?? 30);

try {
    $db = conectarDB();
    $id = $usuario['id'];

    // ── Datos del usuario ──────────────────────
    $stmt = $db->prepare("
        SELECT nombre, email, peso, altura, edad,
               objetivo, nivel_actividad, fecha_registro
        FROM usuarios WHERE id = ?
    ");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    // ── Hábitos del período ────────────────────
    $stmt = $db->prepare("
        SELECT h.*, c.nombre as categoria, c.color
        FROM habitos h
        JOIN categorias c ON c.id = h.categoria_id
        WHERE h.usuario_id = ?
        AND h.fecha >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
        ORDER BY h.fecha DESC
    ");
    $stmt->execute([$id, $periodo]);
    $habitos = $stmt->fetchAll();

    // ── Totales por categoría ──────────────────
    $stmt = $db->prepare("
        SELECT c.nombre, COUNT(*) as total
        FROM habitos h
        JOIN categorias c ON c.id = h.categoria_id
        WHERE h.usuario_id = ?
        AND h.fecha >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
        GROUP BY c.nombre
    ");
    $stmt->execute([$id, $periodo]);
    $porCategoria = [];
    foreach ($stmt->fetchAll() as $r) {
        $porCategoria[$r['nombre']] = $r['total'];
    }

    // ── Racha ─────────────────────────────────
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

    // ── Puntos y nivel ─────────────────────────
    $stmt = $db->prepare("
        SELECT COALESCE(SUM(cantidad),0) as total FROM puntos WHERE usuario_id = ?
    ");
    $stmt->execute([$id]);
    $puntos = (int)$stmt->fetch()['total'];

    $stmt = $db->prepare("
        SELECT * FROM niveles WHERE puntos_minimos <= ? ORDER BY puntos_minimos DESC LIMIT 1
    ");
    $stmt->execute([$puntos]);
    $nivel = $stmt->fetch();

    // ── Insignias ─────────────────────────────
    $stmt = $db->prepare("
        SELECT i.nombre, i.icono, ui.fecha
        FROM usuario_insignias ui
        JOIN insignias i ON i.id = ui.insignia_id
        WHERE ui.usuario_id = ?
        ORDER BY ui.fecha DESC
    ");
    $stmt->execute([$id]);
    $insignias = $stmt->fetchAll();

    // ── Mood de la semana ─────────────────────
    $stmt = $db->prepare("
        SELECT estado, COUNT(*) as total
        FROM estados_animo
        WHERE usuario_id = ?
        AND fecha >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        GROUP BY estado ORDER BY total DESC LIMIT 1
    ");
    $stmt->execute([$id]);
    $moodPrincipal = $stmt->fetch();

    // ── Sesiones Pomodoro ─────────────────────
    $stmt = $db->prepare("
        SELECT COUNT(*) as total,
               COALESCE(SUM(duracion_minutos),0) as minutos
        FROM sesiones_pomodoro
        WHERE usuario_id = ?
        AND tipo = 'trabajo'
        AND fecha >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
    ");
    $stmt->execute([$id, $periodo]);
    $pomodoro = $stmt->fetch();

    // ── Generar PDF ───────────────────────────
    require_once '../../libs/fpdf/fpdf.php';

    $pdf = new FPDF('P', 'mm', 'A4');
    $pdf->SetAutoPageBreak(true, 15);
    $pdf->AddPage();
    $pdf->SetMargins(15, 15, 15);

    // ── Funciones helper ─────────────────────
    function colorVerde($pdf) { $pdf->SetFillColor(46, 204, 113); }
    function colorOscuro($pdf) { $pdf->SetFillColor(26, 26, 46); }
    function colorGris($pdf) { $pdf->SetFillColor(245, 245, 245); }
    function colorFila($pdf, $i) {
        if ($i % 2 === 0) $pdf->SetFillColor(255,255,255);
        else $pdf->SetFillColor(248,248,248);
    }

    // ════ HEADER ═════════════════════════════
    colorOscuro($pdf);
    $pdf->Rect(0, 0, 210, 40, 'F');
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('Arial', 'B', 22);
    $pdf->SetXY(15, 10);
    $pdf->Cell(0, 10, 'MiSaludPlus+', 0, 1, 'L');
    $pdf->SetFont('Arial', '', 11);
    $pdf->SetX(15);
    $pdf->Cell(0, 7, 'Reporte de Habitos Saludables', 0, 1, 'L');

    // Fecha en header
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetXY(130, 12);
    $pdf->Cell(65, 6, 'Generado: '.date('d/m/Y H:i'), 0, 0, 'R');
    $pdf->SetXY(130, 20);
    $pdf->Cell(65, 6, 'Periodo: Ultimos '.$periodo.' dias', 0, 0, 'R');

    $pdf->SetY(48);

    // ════ DATOS DEL USUARIO ══════════════════
    $pdf->SetTextColor(26, 26, 46);
    $pdf->SetFont('Arial', 'B', 13);
    $pdf->Cell(0, 8, 'Informacion del Usuario', 0, 1, 'L');

    // Linea decorativa
    $pdf->SetDrawColor(46, 204, 113);
    $pdf->SetLineWidth(0.8);
    $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
    $pdf->Ln(4);

    $pdf->SetFont('Arial', '', 10);
    $pdf->SetTextColor(80, 80, 80);

    $col1 = [
        'Nombre'   => $user['nombre'],
        'Email'    => $user['email'],
        'Edad'     => $user['edad'] ? $user['edad'].' anos' : 'No especificado',
    ];
    $col2 = [
        'Peso'     => $user['peso'] ? $user['peso'].' kg' : 'No especificado',
        'Altura'   => $user['altura'] ? $user['altura'].' cm' : 'No especificado',
        'Objetivo' => $user['objetivo'] ? str_replace('_',' ',ucfirst($user['objetivo'])) : 'No especificado',
    ];

    $startY = $pdf->GetY();
    $i = 0;
    foreach ($col1 as $k => $v) {
        $pdf->SetXY(15, $startY + $i*7);
        $pdf->SetFont('Arial','B',9); $pdf->Cell(25,6,$k.':',0,0,'L');
        $pdf->SetFont('Arial','',9);  $pdf->Cell(70,6,$v,0,0,'L');

        $pdf->SetXY(110, $startY + $i*7);
        $k2 = array_keys($col2)[$i];
        $v2 = array_values($col2)[$i];
        $pdf->SetFont('Arial','B',9); $pdf->Cell(25,6,$k2.':',0,0,'L');
        $pdf->SetFont('Arial','',9);  $pdf->Cell(60,6,$v2,0,0,'L');
        $i++;
    }
    $pdf->SetY($startY + 28);

    // ════ RESUMEN ESTADÍSTICO ════════════════
    $pdf->Ln(4);
    $pdf->SetFont('Arial','B',13);
    $pdf->SetTextColor(26, 26, 46);
    $pdf->Cell(0, 8, 'Resumen del Periodo', 0, 1, 'L');
    $pdf->SetDrawColor(46, 204, 113);
    $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
    $pdf->Ln(5);

    // 4 tarjetas de stats
    $stats = [
        ['Total habitos', count($habitos), '46,204,113'],
        ['Racha actual',  $racha.' dias',  '52,152,219'],
        ['Puntos totales',$puntos,          '155,89,182'],
        ['Nivel actual',  $nivel['nombre'] ?? 'Principiante', '230,126,34'],
    ];

    $cardW = 42;
    $startX = 15;
    foreach ($stats as $idx => $s) {
        $x = $startX + $idx * ($cardW + 4);
        // Sombra simulada
        $pdf->SetFillColor(220,220,220);
        $pdf->Rect($x+1, $pdf->GetY()+1, $cardW, 22, 'F');
        // Tarjeta
        list($r,$g,$b) = explode(',', $s[2]);
        $pdf->SetFillColor($r,$g,$b);
        $pdf->Rect($x, $pdf->GetY(), $cardW, 22, 'F');
        $pdf->SetTextColor(255,255,255);
        $pdf->SetFont('Arial','B',14);
        $pdf->SetXY($x, $pdf->GetY()+4);
        $pdf->Cell($cardW, 8, $s[1], 0, 0, 'C');
        $pdf->SetFont('Arial','',7);
        $pdf->SetXY($x, $pdf->GetY()+8);
        $pdf->Cell($cardW, 6, $s[0], 0, 0, 'C');
        if ($idx < 3) $pdf->SetXY($startX + ($idx+1)*($cardW+4), $pdf->GetY()-12);
    }
    $pdf->SetY($pdf->GetY() + 14);
    $pdf->SetTextColor(26, 26, 46);

    // ════ HÁBITOS POR CATEGORÍA ══════════════
    $pdf->Ln(6);
    $pdf->SetFont('Arial','B',13);
    $pdf->Cell(0, 8, 'Habitos por Categoria', 0, 1, 'L');
    $pdf->SetDrawColor(46, 204, 113);
    $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
    $pdf->Ln(5);

    $catData = [
        ['Hidratacion', $porCategoria['Hidratación']??0, '52,152,219'],
        ['Ejercicio',   $porCategoria['Ejercicio']??0,   '46,204,113'],
        ['Alimentacion',$porCategoria['Alimentación']??0,'230,126,34'],
        ['Descanso',    $porCategoria['Descanso']??0,    '155,89,182'],
    ];
    $total = max(1, array_sum(array_column($catData, 1)));

    foreach ($catData as $cat) {
        list($r,$g,$b) = explode(',', $cat[2]);
        $pct = round($cat[1]/$total*100);
        $barW = max(2, round($cat[1]/$total*130));

        $pdf->SetFont('Arial','B',9);
        $pdf->SetTextColor(60,60,60);
        $pdf->Cell(35, 6, $cat[0].':', 0, 0, 'L');

        // Barra de fondo
        $pdf->SetFillColor(230,230,230);
        $pdf->Rect($pdf->GetX(), $pdf->GetY()+1, 130, 4, 'F');
        // Barra de valor
        $pdf->SetFillColor($r,$g,$b);
        $pdf->Rect($pdf->GetX(), $pdf->GetY()+1, $barW, 4, 'F');

        $pdf->SetX($pdf->GetX() + 134);
        $pdf->SetFont('Arial','B',9);
        $pdf->SetTextColor($r,$g,$b);
        $pdf->Cell(20, 6, $cat[1].' reg. ('.$pct.'%)', 0, 1, 'L');
        $pdf->Ln(1);
    }

    // ════ GAMIFICACIÓN ═══════════════════════
    $pdf->Ln(3);
    $pdf->SetFont('Arial','B',13);
    $pdf->SetTextColor(26, 26, 46);
    $pdf->Cell(0, 8, 'Gamificacion y Logros', 0, 1, 'L');
    $pdf->SetDrawColor(46, 204, 113);
    $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
    $pdf->Ln(4);

    // Insignias
    $pdf->SetFont('Arial','B',10);
    $pdf->SetTextColor(60,60,60);
    $pdf->Cell(0, 6, 'Insignias obtenidas ('.count($insignias).'):', 0, 1, 'L');
    $pdf->Ln(2);

    if (count($insignias) > 0) {
        $insX = 15; $insY = $pdf->GetY(); $insCol = 0;
        foreach ($insignias as $ins) {
            if ($insCol === 3) { $insCol=0; $insY += 10; }
            $pdf->SetFillColor(232,245,238);
            $pdf->Rect($insX + $insCol*62, $insY, 58, 8, 'F');
            $pdf->SetFont('Arial','',8);
            $pdf->SetTextColor(26,122,74);
            $pdf->SetXY($insX + $insCol*62 + 2, $insY+1);
            $pdf->Cell(54, 6, '* '.$ins['nombre'], 0, 0, 'L');
            $insCol++;
        }
        $pdf->SetY($insY + ceil(count($insignias)/3)*10 + 4);
    } else {
        $pdf->SetFont('Arial','I',9);
        $pdf->SetTextColor(150,150,150);
        $pdf->Cell(0, 6, 'Sin insignias obtenidas aun.', 0, 1, 'L');
    }

    // ════ ESTADO DE ÁNIMO ════════════════════
    $pdf->Ln(3);
    $pdf->SetFont('Arial','B',13);
    $pdf->SetTextColor(26, 26, 46);
    $pdf->Cell(0, 8, 'Bienestar Emocional', 0, 1, 'L');
    $pdf->SetDrawColor(46, 204, 113);
    $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
    $pdf->Ln(4);

    $pdf->SetFont('Arial','',10);
    $pdf->SetTextColor(80,80,80);
    if ($moodPrincipal) {
        $estados = ['feliz'=>'Feliz','motivado'=>'Motivado','normal'=>'Normal','cansado'=>'Cansado','ansioso'=>'Ansioso','triste'=>'Triste'];
        $pdf->Cell(0, 6, 'Estado de animo predominante: '.($estados[$moodPrincipal['estado']]??$moodPrincipal['estado']).' ('.$moodPrincipal['total'].' registros)', 0, 1, 'L');
    } else {
        $pdf->Cell(0, 6, 'Sin registros de estado de animo en este periodo.', 0, 1, 'L');
    }

    // ════ MODO ESTUDIANTE ════════════════════
    if ($pomodoro && $pomodoro['total'] > 0) {
        $pdf->Ln(3);
        $pdf->SetFont('Arial','B',13);
        $pdf->SetTextColor(26, 26, 46);
        $pdf->Cell(0, 8, 'Productividad (Modo Estudiante)', 0, 1, 'L');
        $pdf->SetDrawColor(46, 204, 113);
        $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
        $pdf->Ln(4);
        $pdf->SetFont('Arial','',10);
        $pdf->SetTextColor(80,80,80);
        $horas = round($pomodoro['minutos']/60, 1);
        $pdf->Cell(90, 6, 'Pomodoros completados: '.$pomodoro['total'], 0, 0, 'L');
        $pdf->Cell(90, 6, 'Horas de estudio: '.$horas.'h ('.$pomodoro['minutos'].' min)', 0, 1, 'L');
    }

    // ════ TABLA DE HÁBITOS RECIENTES ═════════
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',13);
    $pdf->SetTextColor(26, 26, 46);
    $pdf->Cell(0, 8, 'Registro Detallado de Habitos (Ultimos '.$periodo.' dias)', 0, 1, 'L');
    $pdf->SetDrawColor(46, 204, 113);
    $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
    $pdf->Ln(4);

    // Header tabla
    colorOscuro($pdf);
    $pdf->SetTextColor(255,255,255);
    $pdf->SetFont('Arial','B',9);
    $pdf->Cell(28, 7, 'Fecha',       1, 0, 'C', true);
    $pdf->Cell(35, 7, 'Categoria',   1, 0, 'C', true);
    $pdf->Cell(80, 7, 'Descripcion', 1, 0, 'C', true);
    $pdf->Cell(25, 7, 'Valor',       1, 0, 'C', true);
    $pdf->Cell(12, 7, 'GPS',         1, 1, 'C', true);

    // Filas
    $pdf->SetFont('Arial','',8);
    $pdf->SetDrawColor(220,220,220);

    $i = 0;
    foreach (array_slice($habitos, 0, 50) as $h) {
        colorFila($pdf, $i);
        $pdf->SetTextColor(60,60,60);
        $desc = mb_substr($h['descripcion'], 0, 45, 'UTF-8');
        $val  = $h['valor'] ? $h['valor'].($h['unidad']?' '.$h['unidad']:'') : '—';
        $gps  = ($h['latitud'] && $h['longitud']) ? 'Si' : 'No';
        $pdf->Cell(28, 6, $h['fecha'],     1, 0, 'C', true);
        $pdf->Cell(35, 6, $h['categoria'], 1, 0, 'C', true);
        $pdf->Cell(80, 6, $desc,           1, 0, 'L', true);
        $pdf->Cell(25, 6, $val,            1, 0, 'C', true);
        $pdf->Cell(12, 6, $gps,            1, 1, 'C', true);
        $i++;
    }

    if (count($habitos) > 50) {
        $pdf->SetFont('Arial','I',8);
        $pdf->SetTextColor(150,150,150);
        $pdf->Cell(0, 6, '... y '.(count($habitos)-50).' registros mas.', 0, 1, 'R');
    }

    // ════ RECOMENDACIONES FINALES ═════════════
    $pdf->Ln(5);
    colorVerde($pdf);
    $pdf->SetFillColor(232,245,238);
    $pdf->SetTextColor(15,110,86);
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(0, 7, '  Recomendaciones para el proximo periodo:', 0, 1, 'L', true);
    $pdf->SetFont('Arial','',9);
    $pdf->SetTextColor(60,60,60);
    $pdf->SetFillColor(245,252,248);

    $recs = [];
    if (($porCategoria['Hidratación']??0) < 7)  $recs[] = '+ Incrementa tus registros de hidratacion. Lo ideal es tomar agua varias veces al dia.';
    if (($porCategoria['Ejercicio']??0) < 5)     $recs[] = '+ Aumenta tu actividad fisica. Intenta al menos 30 minutos de ejercicio 3 veces por semana.';
    if (($porCategoria['Descanso']??0) < 5)      $recs[] = '+ Registra mas tu descanso. Dormir 7-9 horas es fundamental para tu salud.';
    if ($racha < 3)                               $recs[] = '+ Construye una racha registrando al menos un habito cada dia.';
    if (count($habitos) >= 20)                    $recs[] = '+ Excelente constancia! Llevas '.$racha.' dias de racha. Sigue asi.';
    if (empty($recs))                             $recs[] = '+ Estas haciendo un excelente trabajo. Mantén la constancia!';

    foreach ($recs as $rec) {
        $pdf->Cell(0, 6, $rec, 0, 1, 'L', true);
    }

    // ════ FOOTER ═════════════════════════════
    $pdf->SetY(-20);
    $pdf->SetFont('Arial','I',8);
    $pdf->SetTextColor(150,150,150);
    $pdf->Cell(0, 5, 'MiSaludPlus+ | Reporte generado el '.date('d/m/Y').' | Proyecto UNAD 2025', 0, 0, 'C');

    // Enviar PDF
    $filename = 'MiSaludPlus_Reporte_'.date('Y-m-d').'.pdf';
    $pdf->Output('D', $filename);

} catch (Exception $e) {
    http_response_code(500);
    die('Error: '.$e->getMessage());
}
?>