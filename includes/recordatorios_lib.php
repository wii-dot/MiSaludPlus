<?php
require_once __DIR__ . '/notificaciones_schema.php';

function obtenerPreferencias(PDO $db, int $usuarioId): array
{
    $stmt = $db->prepare('SELECT * FROM preferencias_notificacion WHERE usuario_id = ?');
    $stmt->execute([$usuarioId]);
    $prefs = $stmt->fetch();

    if (!$prefs) {
        $db->prepare("
            INSERT INTO preferencias_notificacion (usuario_id, nav_navegador, nav_email, nav_push)
            VALUES (?, 1, 0, 0)
        ")->execute([$usuarioId]);
        return [
            'usuario_id'     => $usuarioId,
            'nav_navegador'  => 1,
            'nav_email'      => 0,
            'nav_push'       => 0,
        ];
    }

    return $prefs;
}

function diaSemanaActual(): int
{
    return (int) date('N');
}

function diasCoinciden(string $diasSemana): bool
{
    $hoy = diaSemanaActual();
    $dias = array_map('intval', array_filter(explode(',', $diasSemana)));
    return in_array($hoy, $dias, true);
}

function horaCoincide(string $horaRecordatorio, ?string $horaRef = null): bool
{
    $ref = $horaRef ?? date('H:i');
    $hRec = substr($horaRecordatorio, 0, 5);
    return $hRec === $ref;
}

function yaEnviadoHoy(PDO $db, int $usuarioId, int $recordatorioId, string $canal): bool
{
    $stmt = $db->prepare("
        SELECT id FROM notificaciones_log
        WHERE usuario_id = ? AND recordatorio_id = ? AND canal = ? AND fecha_envio = CURDATE()
        LIMIT 1
    ");
    $stmt->execute([$usuarioId, $recordatorioId, $canal]);
    return (bool) $stmt->fetch();
}

function marcarNotificacionEnviada(PDO $db, int $usuarioId, int $recordatorioId, string $canal): void
{
    $stmt = $db->prepare("
        INSERT IGNORE INTO notificaciones_log (usuario_id, recordatorio_id, canal, fecha_envio)
        VALUES (?, ?, ?, CURDATE())
    ");
    $stmt->execute([$usuarioId, $recordatorioId, $canal]);
}

function iconoPorTipo(string $tipo): string
{
    return match ($tipo) {
        'agua'      => '💧',
        'ejercicio' => '🏃',
        'sueno'     => '😴',
        default     => '🔔',
    };
}

function recordatoriosPendientes(PDO $db, int $usuarioId, string $canal): array
{
    $prefs = obtenerPreferencias($db, $usuarioId);
    $col = match ($canal) {
        'email'      => 'nav_email',
        'push'       => 'nav_push',
        default      => 'nav_navegador',
    };

    if (empty($prefs[$col])) {
        return [];
    }

    $stmt = $db->prepare("
        SELECT r.* FROM recordatorios r
        WHERE r.usuario_id = ? AND r.activo = 1
    ");
    $stmt->execute([$usuarioId]);
    $pendientes = [];

    foreach ($stmt->fetchAll() as $r) {
        if (!diasCoinciden($r['dias_semana'])) {
            continue;
        }
        if (!horaCoincide($r['hora'])) {
            continue;
        }
        if (yaEnviadoHoy($db, $usuarioId, (int) $r['id'], $canal)) {
            continue;
        }
        $r['icono'] = iconoPorTipo($r['tipo']);
        $pendientes[] = $r;
    }

    return $pendientes;
}
