<?php
function ensureNotificacionesTables(PDO $db): void
{
    $db->exec("
        CREATE TABLE IF NOT EXISTS recordatorios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT NOT NULL,
            tipo ENUM('agua','ejercicio','sueno','personalizado') NOT NULL DEFAULT 'personalizado',
            titulo VARCHAR(120) NOT NULL,
            mensaje TEXT NOT NULL,
            hora TIME NOT NULL,
            dias_semana VARCHAR(20) NOT NULL DEFAULT '1,2,3,4,5,6,7',
            activo TINYINT(1) NOT NULL DEFAULT 1,
            creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_usuario (usuario_id),
            INDEX idx_activo (activo, hora)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS preferencias_notificacion (
            usuario_id INT PRIMARY KEY,
            nav_navegador TINYINT(1) NOT NULL DEFAULT 1,
            nav_email TINYINT(1) NOT NULL DEFAULT 0,
            nav_push TINYINT(1) NOT NULL DEFAULT 0,
            actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS notificaciones_log (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT NOT NULL,
            recordatorio_id INT NOT NULL,
            canal ENUM('navegador','email','push') NOT NULL,
            fecha_envio DATE NOT NULL,
            UNIQUE KEY uniq_envio_dia (usuario_id, recordatorio_id, canal, fecha_envio),
            INDEX idx_fecha (fecha_envio)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS push_subscriptions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT NOT NULL,
            endpoint TEXT NOT NULL,
            p256dh VARCHAR(255) NOT NULL,
            auth VARCHAR(255) NOT NULL,
            creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_endpoint (endpoint(191)),
            INDEX idx_usuario (usuario_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}

function plantillasRecordatorio(): array
{
    return [
        'agua' => [
            'titulo'  => 'Hora de tomar agua',
            'mensaje' => 'Recuerda hidratarte. ¡Toma un vaso de agua!',
            'hora'    => '08:00:00',
        ],
        'ejercicio' => [
            'titulo'  => 'No olvides entrenar',
            'mensaje' => 'Es momento de moverte. ¡Tu cuerpo te lo agradecerá!',
            'hora'    => '18:00:00',
        ],
        'sueno' => [
            'titulo'  => 'Hora de dormir',
            'mensaje' => 'Prepara tu descanso. Desconéctate y duerme bien.',
            'hora'    => '22:00:00',
        ],
    ];
}

function sembrarRecordatoriosPorDefecto(PDO $db, int $usuarioId): void
{
    $stmt = $db->prepare('SELECT COUNT(*) AS n FROM recordatorios WHERE usuario_id = ?');
    $stmt->execute([$usuarioId]);
    if ((int) $stmt->fetch()['n'] > 0) {
        return;
    }

    $insert = $db->prepare("
        INSERT INTO recordatorios (usuario_id, tipo, titulo, mensaje, hora, dias_semana, activo)
        VALUES (?, ?, ?, ?, ?, '1,2,3,4,5,6,7', 1)
    ");

    foreach (plantillasRecordatorio() as $tipo => $p) {
        $insert->execute([$usuarioId, $tipo, $p['titulo'], $p['mensaje'], $p['hora']]);
    }

    $db->prepare("
        INSERT IGNORE INTO preferencias_notificacion (usuario_id, nav_navegador, nav_email, nav_push)
        VALUES (?, 1, 0, 0)
    ")->execute([$usuarioId]);
}
