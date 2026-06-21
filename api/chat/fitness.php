<?php
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
require_once __DIR__ . '/../../config/anthropic.php';

$headers = function_exists('getallheaders') ? getallheaders() : [];
if (!$headers) {
    $headers = [];
}
$authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';
$token = $authHeader !== '' ? preg_replace('/^Bearer\s+/i', '', $authHeader) : null;
$usuario = $token ? verificarToken($token) : null;

if (!$usuario) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

if (ANTHROPIC_API_KEY === '') {
    http_response_code(503);
    echo json_encode([
        'error' => 'Falta configurar la clave de Anthropic. Define ANTHROPIC_API_KEY en el sistema o crea config/anthropic.local.php con define(\'ANTHROPIC_API_KEY\', \'...\');'
    ]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['error' => 'JSON inválido']);
    exit;
}

$messages = $input['messages'] ?? null;
if (!is_array($messages) || $messages === []) {
    http_response_code(400);
    echo json_encode(['error' => 'messages es obligatorio']);
    exit;
}

$clean = [];
foreach ($messages as $m) {
    if (!is_array($m) || !isset($m['role'], $m['content'])) {
        continue;
    }
    if (!in_array($m['role'], ['user', 'assistant'], true)) {
        continue;
    }
    $content = is_string($m['content']) ? $m['content'] : '';
    if (strlen($content) > 12000) {
        $content = substr($content, 0, 12000);
    }
    $clean[] = ['role' => $m['role'], 'content' => $content];
}

if ($clean === []) {
    http_response_code(400);
    echo json_encode(['error' => 'No hay mensajes válidos']);
    exit;
}

$clean = array_slice($clean, -20);

$model = isset($input['model']) && is_string($input['model']) ? $input['model'] : 'claude-sonnet-4-20250514';
$maxTokens = isset($input['max_tokens']) ? (int) $input['max_tokens'] : 1000;
$maxTokens = max(1, min($maxTokens, 4096));

$payload = [
    'model'       => $model,
    'max_tokens'  => $maxTokens,
    'messages'    => $clean,
];

if (!empty($input['system']) && is_string($input['system'])) {
    $payload['system'] = substr($input['system'], 0, 20000);
}

$body = json_encode($payload, JSON_UNESCAPED_UNICODE);
if ($body === false) {
    http_response_code(500);
    echo json_encode(['error' => 'No se pudo preparar la petición']);
    exit;
}

$ch = curl_init('https://api.anthropic.com/v1/messages');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'x-api-key: ' . ANTHROPIC_API_KEY,
        'anthropic-version: 2023-06-01',
    ],
    CURLOPT_POSTFIELDS     => $body,
    CURLOPT_TIMEOUT        => 120,
]);

$response = curl_exec($ch);
$curlErr  = curl_error($ch);
$httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false) {
    http_response_code(502);
    echo json_encode(['error' => 'No se pudo contactar al servicio de IA: ' . $curlErr]);
    exit;
}

$data = json_decode($response, true);
if (!is_array($data)) {
    http_response_code(502);
    echo json_encode(['error' => 'Respuesta inválida del servicio de IA']);
    exit;
}

if ($httpCode >= 200 && $httpCode < 300) {
    echo $response;
    exit;
}

http_response_code($httpCode >= 400 ? $httpCode : 502);
$msg = 'Error del proveedor de IA';
if (isset($data['error']['message']) && is_string($data['error']['message'])) {
    $msg = $data['error']['message'];
} elseif (isset($data['error']) && is_string($data['error'])) {
    $msg = $data['error'];
}
echo json_encode(['error' => $msg]);
