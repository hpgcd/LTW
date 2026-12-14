<?php
declare(strict_types=1);

/** API trả JSON. Mọi thao tác ghi đều kiểm tra session và CSRF ở máy chủ. */
function handle_api(string $path, string $method): never
{
    if ($path === 'api/page') {
        api_method($method, 'GET');
        $page = resolve_page(trim((string) ($_GET['path'] ?? ''), '/'));
        $user = $page['admin'] ? require_admin(true) : null;
        $data = page_data($page, $_GET);
        $notice = $page['admin'] ? ($_SESSION['flash'] ?? null) : null;
        if ($page['admin']) {
            unset($_SESSION['flash']);
        }
        json_response([
            'ok' => true,
            'page' => $page,
            'data' => $data,
            'user' => $user,
            'csrf' => csrf(),
            'today' => date('d/m/Y'),
            'year' => date('Y'),
            'notice' => $notice,
            'logged_in' => is_admin()
        ]);
    }

    if ($path === 'api/lookup') {
        api_method($method, 'GET');
        $q = plate((string) ($_GET['q'] ?? ''));
        if (!preg_match('/^\\d{2}[A-Z0-9]{4,13}$/', $q)) {
            throw new DomainException('Nhập biển số hợp lệ, ví dụ 30A-123.45.');
        }
        $result = records($_GET, true);
        foreach ($result['rows'] as &$row) {
            unset($row['created_by'], $row['creator_name'], $row['created_at']);
        }
        unset($row);
        json_response(['ok' => true, 'result' => $result, 'total' => $result['total']]);
    }

    if ($path === 'api/login') {
        api_method($method, 'POST');
        csrf_check();
        $error = login_attempt($_POST);
        if ($error) {
            json_response(['ok' => false, 'message' => $error], 422);
        }
        json_response(['ok' => true, 'redirect' => 'admin']);
    }

    // Từ đây trở xuống chỉ admin đăng nhập mới được sử dụng.
    require_admin(true);

    switch ($path) {
        case 'api/list':
            api_method($method, 'GET');
            $resource = api_resource($_GET);
            $result = listing($resource, $_GET);
            json_response(['ok' => true, 'result' => $result, 'total' => $result['total']]);

        case 'api/statistics':
            api_method($method, 'GET');
            json_response(['ok' => true, 'data' => statistics($_GET)]);

        case 'api/fine':
            api_method($method, 'GET');
            $row = one('SELECT reference_fine FROM violation_types WHERE id=?', [
                (int) ($_GET['id'] ?? 0)
            ]);
            json_response(['ok' => (bool) $row, 'fine' => $row['reference_fine'] ?? 0], $row ? 200 : 404);

        case 'api/status':
            api_method($method, 'POST');
            csrf_check();
            $id = (int) ($_POST['id'] ?? 0);
            $status = $_POST['status'] ?? '';
            if (!in_array($status, ['pending', 'processed'], true)) {
                throw new DomainException('Trạng thái không hợp lệ.');
            }
            if (!one('SELECT id FROM violations WHERE id=?', [$id])) {
                throw new OutOfBoundsException('Hồ sơ không tồn tại.');
            }
            query('UPDATE violations SET status=? WHERE id=?', [$status, $id]);
            json_response([
                'ok' => true,
                'message' => 'Đã cập nhật trạng thái hồ sơ.',
                'status' => $status
            ]);

        case 'api/save':
            api_method($method, 'POST');
            csrf_check();
            $resource = api_resource($_POST);
            $id = empty($_POST['id']) ? null : integer_value($_POST['id']);
            if (!empty($_POST['id']) && !$id) {
                throw new DomainException('Mã bản ghi không hợp lệ.');
            }
            [$errors, $saved] = save_resource($resource, $id, $_POST);
            if ($errors) {
                json_response([
                    'ok' => false,
                    'message' => 'Kiểm tra lại những thông tin được đánh dấu.',
                    'errors' => $errors
                ], 422);
            }
            flash('Đã ' . ($id ? 'cập nhật' : 'thêm') . ' ' . RESOURCES[$resource]['singular'] . '.');
            json_response([
                'ok' => true,
                'id' => $saved,
                'redirect' => $resource === 'violations'
                    ? 'admin/ho-so/' . $saved
                    : 'admin/' . $resource
            ]);

        case 'api/delete':
            api_method($method, 'POST');
            csrf_check();
            $resource = api_resource($_POST);
            delete_resource($resource, (int) ($_POST['id'] ?? 0));
            json_response(['ok' => true, 'message' => 'Đã xóa ' . RESOURCES[$resource]['singular'] . '.']);

        case 'api/logout':
            api_method($method, 'POST');
            csrf_check();
            $_SESSION = [];
            session_regenerate_id(true);
            json_response(['ok' => true, 'redirect' => 'admin/login']);

        default:
            throw new OutOfBoundsException('Không tìm thấy chức năng.');
    }
}

function api_resource(array $input): string
{
    $resource = (string) ($input['resource'] ?? '');
    if (!isset(RESOURCES[$resource])) {
        throw new OutOfBoundsException('Danh mục không hợp lệ.');
    }
    return $resource;
}

function api_method(string $actual, string $expected): void
{
    if ($actual !== $expected) {
        header('Allow: ' . $expected);
        json_response(['ok' => false, 'message' => 'Phương thức không hợp lệ.'], 405);
    }
}
