<?php
// Configuración de correo (XAMPP: activar sendmail o usar SMTP externo)
define('MAIL_ENABLED', true);
define('MAIL_FROM', 'noreply@misaludplus.local');
define('MAIL_FROM_NAME', 'MiSaludPlus+');

function enviarCorreoRecordatorio(string $destino, string $nombre, string $titulo, string $mensaje): bool
{
    if (!MAIL_ENABLED || !filter_var($destino, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $asunto = 'MiSaludPlus+ — ' . $titulo;
    $cuerpo = "Hola {$nombre},\n\n";
    $cuerpo .= $mensaje . "\n\n";
    $cuerpo .= "— MiSaludPlus+\n";
    $cuerpo .= "http://localhost/MiSaludPlus/pages/recordatorios.php\n";

    $headers = [
        'From: ' . MAIL_FROM_NAME . ' <' . MAIL_FROM . '>',
        'Reply-To: ' . MAIL_FROM,
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . phpversion(),
    ];

    return @mail($destino, '=?UTF-8?B?' . base64_encode($asunto) . '?=', $cuerpo, implode("\r\n", $headers));
}
