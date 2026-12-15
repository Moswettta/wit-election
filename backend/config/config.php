<?php
/**
 * Women in Tech (WIT) - Election Monitoring System
 * Configuration - Pure PHP, no framework
 */

declare(strict_types=1);

// Prevent direct access
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'config.php') {
    http_response_code(403);
    exit('Forbidden');
}

// Environment
define('APP_NAME', 'Women in Tech (WIT)');
define('APP_TAGLINE', 'Election Monitoring & Form 34A Parallel Tally Platform');
define('APP_VERSION', '1.0.0');
define('APP_ENV', getenv('APP_ENV') ?: 'development');

define('ROOT_PATH', dirname(__DIR__, 2));
define('BACKEND_PATH', ROOT_PATH . '/backend');
define('FRONTEND_PATH', ROOT_PATH . '/frontend');
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('LOG_PATH', ROOT_PATH . '/logs');

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'wit_election');
define('DB_USER', getenv('DB_USER') ?: 'wit_user');
define('DB_PASS', getenv('DB_PASS') ?: 'change_this_strong_password');
define('DB_CHARSET', 'utf8mb4');

define('SESSION_NAME', 'WIT_SESSID');
define('SESSION_LIFETIME', 3600 * 4);
define('CSRF_TOKEN_NAME', 'wit_csrf');
define('PASSWORD_COST', 12);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_MINUTES', 15);

define('MAX_UPLOAD_SIZE', 8 * 1024 * 1024);
define('ALLOWED_MIME', ['image/jpeg', 'image/png', 'image/webp', 'application/pdf']);
define('ALLOWED_EXT', ['jpg', 'jpeg', 'png', 'webp', 'pdf']);

define('RATE_LIMIT_GLOBAL', 300);
define('RATE_LIMIT_AUTH', 20);
define('RATE_LIMIT_UPLOAD', 30);
define('RATE_WINDOW', 900);

define('TOTP_ISSUER', 'Women in Tech WIT');
define('TOTP_DIGITS', 6);
define('TOTP_PERIOD', 30);

define('SEO_KEYWORDS', 'Women in Tech, WIT, Kenya election, Form 34A, parallel tally, constituency results, polling station, citizen observation, election monitoring, Kenya 2027');
define('SEO_DESCRIPTION', 'Women in Tech (WIT) - Independent citizen Form 34A verification and parallel tally platform for Kenya elections. Not affiliated with IEBC.');

date_default_timezone_set('Africa/Nairobi');

if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
    ini_set('log_errors', '1');
    ini_set('error_log', LOG_PATH . '/php_errors.log');
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

foreach ([UPLOAD_PATH, LOG_PATH] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
}
