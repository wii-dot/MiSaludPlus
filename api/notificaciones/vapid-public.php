<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../../config/push.php';

echo json_encode([
    'publicKey' => vapidPublicKeyBase64Url(),
    'habilitado' => vapidPublicKeyBase64Url() !== null,
]);
