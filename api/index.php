<?php
/**
 * API · Punto de entrada
 * Aloje aquí los endpoints PHP del sistema (p. ej. api/auth/login.php).
 */
header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'ok'      => true,
    'service' => 'admin-obra API',
], JSON_UNESCAPED_UNICODE);
