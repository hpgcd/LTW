<?php
declare(strict_types=1);
const ROOT = __DIR__ . '/..';
$GLOBALS['config'] = require ROOT . '/config/app.php';
// Detect the extracted folder when the project is served from htdocs.
$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$projectRoot = realpath(ROOT . '/..');
if (PHP_SAPI !== 'cli' && $documentRoot !== false && $projectRoot !== false) {
    $documentRoot = rtrim(str_replace('\\', '/', $documentRoot), '/');
    $projectRoot = str_replace('\\', '/', $projectRoot);
    if (str_starts_with($projectRoot, $documentRoot . '/')) {
        $relativePath = substr($projectRoot, strlen($documentRoot) + 1);
        $GLOBALS['config']['base_url'] = '/' . implode('/', array_map('rawurlencode', explode('/', $relativePath)));
    } elseif ($projectRoot === $documentRoot) {
        $GLOBALS['config']['base_url'] = '';
    }
}
date_default_timezone_set($GLOBALS['config']['timezone']);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', ROOT . '/storage/php-error.log');
session_name('ltwb3_session');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'path' => $GLOBALS['config']['base_url'] . '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);
session_start();

// Nạp cấu hình, tiện ích, truy vấn, kiểm tra dữ liệu và nghiệp vụ.
require __DIR__ . '/../config/resources.php';
require __DIR__ . '/core/database.php';
require __DIR__ . '/core/http.php';
require __DIR__ . '/core/session.php';
require __DIR__ . '/core/format.php';
require __DIR__ . '/core/validation.php';
require __DIR__ . '/services/image-service.php';
require __DIR__ . '/repositories/options.php';
require __DIR__ . '/repositories/violations.php';
require __DIR__ . '/repositories/lists.php';
require __DIR__ . '/repositories/statistics.php';
require __DIR__ . '/validation/violations.php';
require __DIR__ . '/validation/vehicles.php';
require __DIR__ . '/validation/types.php';
require __DIR__ . '/validation/evidence.php';
require __DIR__ . '/validation/users.php';
require __DIR__ . '/services/save-service.php';
require __DIR__ . '/services/delete-service.php';
require __DIR__ . '/services/login-service.php';
