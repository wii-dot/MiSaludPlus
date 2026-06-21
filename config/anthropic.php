<?php
/**
 * Clave de Anthropic: variable de entorno ANTHROPIC_API_KEY
 * o archivo opcional config/anthropic.local.php con: define('ANTHROPIC_API_KEY', 'sk-ant-api03-...');
 */
if (file_exists(__DIR__ . '/anthropic.local.php')) {
    require_once __DIR__ . '/anthropic.local.php';
}
if (!defined('ANTHROPIC_API_KEY')) {
    $env = getenv('ANTHROPIC_API_KEY');
    define('ANTHROPIC_API_KEY', ($env !== false && $env !== '') ? $env : '');
}
