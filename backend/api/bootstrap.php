<?php
/**
 * Common bootstrap for all API endpoints
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/Security.php';
require_once __DIR__ . '/../lib/Auth.php';
require_once __DIR__ . '/../lib/Totp.php';

Security::startSecureSession();
Security::setSecurityHeaders();

header('Content-Type: application/json; charset=utf-8');

// Global rate limit
$ip = Security::getClientIp();
if (!Security::checkRateLimit($ip, 'global', RATE_LIMIT_GLOBAL, RATE_WINDOW)) {
    http_response_code(429);
    echo json_encode(['error' => 'Too many requests']);
    exit;
}

function jsonResponse(array $data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function jsonError(string $message, int $code = 400): void
{
    jsonResponse(['error' => $message], $code);
}
