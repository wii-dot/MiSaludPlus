<?php
// Claves VAPID para Web Push (generar con: npx web-push generate-vapid-keys)
// Dejar vacío desactiva el envío push desde el servidor; la suscripción en cliente sigue guardándose.
define('VAPID_PUBLIC_KEY', '');
define('VAPID_PRIVATE_KEY', '');
define('VAPID_SUBJECT', 'mailto:admin@misaludplus.local');

function vapidPublicKeyBase64Url(): ?string
{
    $key = trim(VAPID_PUBLIC_KEY);
    return $key !== '' ? $key : null;
}
