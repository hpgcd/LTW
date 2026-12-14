<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';
require ROOT . '/app/routes.php';
require ROOT . '/app/controllers/page-controller.php';
require ROOT . '/app/controllers/api-controller.php';
require ROOT . '/app/controllers/report-controller.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: SAMEORIGIN');
header('Cache-Control: no-store');

$base = $GLOBALS['config']['base_url'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$path = trim($uri === $base || str_starts_with($uri, $base . '/')
    ? substr($uri, strlen($base))
    : $uri, '/');
$method = $_SERVER['REQUEST_METHOD'];

try {
    if (str_starts_with($path, 'api/')) {
        handle_api($path, $method);
    }
    if ($method !== 'GET') {
        api_method($method, 'GET');
    }
    if ($path === 'admin/bao-cao/csv') {
        require_admin();
        export_report($_GET);
    }
    $page = resolve_page($path);
    if ($page['admin']) {
        require_admin();
    }
    if ($path === 'admin/login' && is_admin()) {
        redirect('admin');
    }
    // Kiểm tra bản ghi để URL không tồn tại vẫn trả đúng HTTP 404.
    if ($page['name'] === 'detail' && !record_detail($page['id'])) {
        throw new OutOfBoundsException('Không tìm thấy hồ sơ.');
    }
    if ($page['name'] === 'form' && $page['id']) {
        resource_item($page['resource'], $page['id']);
    }
} catch (Throwable $error) {
    $status = $error instanceof OutOfBoundsException ? 404
        : ($error instanceof DomainException ? 422 : 500);
    $message = $status === 500
        ? 'Không thể xử lý yêu cầu. Vui lòng kiểm tra kết nối CSDL hoặc xem nhật ký ứng dụng.'
        : $error->getMessage();
    if ($status === 500) {
        error_log((string) $error);
    }
    if (str_starts_with($path, 'api/')) {
        json_response(['ok' => false, 'message' => $message], $status);
    }
    http_response_code($status);
}

// Chỉ cung cấp vỏ HTML và đường dẫn gốc. Toàn bộ giao diện ở frontend/pages/**/*.html.
header('Content-Type: text/html; charset=utf-8');
echo str_replace(
    '<base href="/LTWB3/" />',
    '<base href="' . e(url()) . '" />',
    file_get_contents(ROOT . '/../frontend/index.html')
);
