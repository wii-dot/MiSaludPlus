<?php
// HS256 exige clave HMAC >= 256 bits (32 bytes); la anterior era demasiado corta.
define('JWT_SECRET', 'misaludplus_clave_hmac_hs256_256bits_minimo_desarrollo_2026');
define('JWT_EXPIRACION', 86400);

require_once __DIR__ . '/../libs/php-jwt/src/JWTExceptionWithPayloadInterface.php';
foreach (glob(__DIR__ . '/../libs/php-jwt/src/*.php') as $jwtFile) {
    if (basename($jwtFile) === 'JWTExceptionWithPayloadInterface.php') {
        continue;
    }
    require_once $jwtFile;
}

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function generarToken($usuario_id, $email) {
    $payload = [
        'iat'   => time(),
        'exp'   => time() + JWT_EXPIRACION,
        'id'    => $usuario_id,
        'email' => $email
    ];
    return JWT::encode($payload, JWT_SECRET, 'HS256');
}

function verificarToken($token) {
    try {
        $decoded = JWT::decode($token, new Key(JWT_SECRET, 'HS256'));
        return (array) $decoded;
    } catch (Exception $e) {
        return null;
    }
}
?>