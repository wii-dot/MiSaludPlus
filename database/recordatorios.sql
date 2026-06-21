-- MiSaludPlus+ — Tablas de recordatorios y notificaciones
-- Ejecutar en phpMyAdmin o: mysql -u root misaludplus < database/recordatorios.sql

USE misaludplus;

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
    INDEX idx_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS preferencias_notificacion (
    usuario_id INT PRIMARY KEY,
    nav_navegador TINYINT(1) NOT NULL DEFAULT 1,
    nav_email TINYINT(1) NOT NULL DEFAULT 0,
    nav_push TINYINT(1) NOT NULL DEFAULT 0,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS notificaciones_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    recordatorio_id INT NOT NULL,
    canal ENUM('navegador','email','push') NOT NULL,
    fecha_envio DATE NOT NULL,
    UNIQUE KEY uniq_envio_dia (usuario_id, recordatorio_id, canal, fecha_envio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS push_subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    endpoint TEXT NOT NULL,
    p256dh VARCHAR(255) NOT NULL,
    auth VARCHAR(255) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_endpoint (endpoint(191)),
    INDEX idx_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
