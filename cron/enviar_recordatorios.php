<?php
/**
 * Ejecutar cada minuto (Programador de tareas de Windows o cron):
 * php c:\xampp\htdocs\MiSaludPlus\cron\enviar_recordatorios.php
 */
if (php_sapi_name() !== 'cli' && !isset($_GET['clave'])) {
    die('Ejecutar desde CLI o con ?clave=CRON_SECRET');
}

define('CRON_SECRET', 'misaludplus_cron_2025');

if (php_sapi_name() !== 'cli') {
    if (($_GET['clave'] ?? '') !== CRON_SECRET) {
        http_response_code(403);
        die('Forbidden');
    }
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/mail.php';
require_once __DIR__ . '/../includes/notificaciones_schema.php';
require_once __DIR__ . '/../includes/recordatorios_lib.php';

$log = [];
$horaRef = date('H:i');

try {
    $db = conectarDB();
    ensureNotificacionesTables($db);

    $usuarios = $db->query("
        SELECT u.id, u.nombre, u.email, p.nav_email
        FROM usuarios u
        JOIN preferencias_notificacion p ON p.usuario_id = u.id
        WHERE u.activo = 1 AND p.nav_email = 1
    ")->fetchAll();

    foreach ($usuarios as $u) {
        $stmt = $db->prepare("
            SELECT * FROM recordatorios
            WHERE usuario_id = ? AND activo = 1
        ");
        $stmt->execute([$u['id']]);

        foreach ($stmt->fetchAll() as $r) {
            if (!diasCoinciden($r['dias_semana'])) {
                continue;
            }
            if (!horaCoincide($r['hora'], $horaRef)) {
                continue;
            }
            if (yaEnviadoHoy($db, (int) $u['id'], (int) $r['id'], 'email')) {
                continue;
            }

            $icono = iconoPorTipo($r['tipo']);
            $mensaje = $icono . ' ' . $r['mensaje'];
            $ok = enviarCorreoRecordatorio($u['email'], $u['nombre'], $r['titulo'], $mensaje);

            if ($ok) {
                marcarNotificacionEnviada($db, (int) $u['id'], (int) $r['id'], 'email');
                $log[] = "Email → {$u['email']}: {$r['titulo']}";
            } else {
                $log[] = "Fallo email → {$u['email']}: {$r['titulo']}";
            }
        }
    }

    if (php_sapi_name() === 'cli') {
        echo date('Y-m-d H:i:s') . "\n";
        echo $log ? implode("\n", $log) . "\n" : "Sin recordatorios pendientes.\n";
    } else {
        header('Content-Type: application/json');
        echo json_encode(['hora' => $horaRef, 'enviados' => $log]);
    }
} catch (Exception $e) {
    if (php_sapi_name() === 'cli') {
        fwrite(STDERR, $e->getMessage() . "\n");
        exit(1);
    }
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
