<?php
declare(strict_types=1);

function delete_resource(string $resource, int $id): void
{
    $table = RESOURCES[$resource]['table'];
    $old = one("SELECT * FROM $table WHERE id=?", [$id]);
    if (!$old) {
        throw new DomainException('Bản ghi không còn tồn tại.');
    }
    if ($resource === 'users') {
        if ($id === (int) $_SESSION['user_id']) {
            throw new DomainException('Không thể xóa tài khoản đang đăng nhập.');
        }
        if (
            $old['is_active'] &&
            (int) query('SELECT COUNT(*) FROM users WHERE is_active=1')->fetchColumn() <= 1
        ) {
            throw new DomainException('Phải giữ ít nhất một admin hoạt động.');
        }
    }
    $paths = [];
    if ($resource === 'violations') {
        $paths = array_column(
            all('SELECT file_path FROM violation_evidence WHERE violation_id=?', [$id]),
            'file_path'
        );
    }
    if ($resource === 'evidence') {
        $paths = [$old['file_path']];
    }
    try {
        query("DELETE FROM $table WHERE id=?", [$id]);
    } catch (PDOException $error) {
        if ((int) ($error->errorInfo[1] ?? 0) === 1451) {
            throw new DomainException('Không thể xóa: bản ghi đang được hồ sơ vi phạm sử dụng.');
        }
        throw $error;
    }
    foreach ($paths as $path) {
        remove_image($path);
    }
}
