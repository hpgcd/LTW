<?php
declare(strict_types=1);

function resolve_page(string $path): array
{
    if (in_array($path, ['', 'tra-cuu', 'index.php', 'index.html'], true)) {
        return page_info('lookup', 'Tra cứu vi phạm giao thông');
    }
    if ($path === 'huong-dan') {
        return page_info('guide', 'Hướng dẫn tra cứu');
    }
    if ($path === 'admin/login') {
        return page_info('login', 'Đăng nhập quản trị');
    }
    if (preg_match('#^(admin/)?ho-so/(\\d+)$#', $path, $matches)) {
        $admin = !empty($matches[1]);
        $id = (int) $matches[2];
        return page_info('detail', 'Chi tiết hồ sơ #' . $id, $admin, [
            'id' => $id,
            'active' => 'violations'
        ]);
    }
    if ($path === 'admin' || $path === 'admin/thong-ke') {
        return page_info('dashboard', 'Tổng quan hệ thống', true);
    }
    if ($path === 'admin/bao-cao' || $path === 'admin/bao-cao/in') {
        return page_info('reports', 'Báo cáo vi phạm', true, [
            'print' => $path === 'admin/bao-cao/in'
        ]);
    }
    if (preg_match(
        '#^admin/(violations|vehicles|types|evidence|users)(?:/(create|\\d+/edit))?$#',
        $path,
        $matches
    )) {
        $resource = $matches[1];
        $action = $matches[2] ?? '';
        $meta = RESOURCES[$resource];
        $id = $action !== '' && $action !== 'create' ? (int) $action : null;
        $title = $action === ''
            ? $meta['title']
            : ($id ? 'Chỉnh sửa ' : 'Thêm ') . $meta['singular'];

        return page_info($action === '' ? 'listing' : 'form', $title, true, [
            'resource' => $resource,
            'id' => $id,
            'active' => $resource
        ]);
    }
    throw new OutOfBoundsException('Không tìm thấy trang.');
}

function page_info(string $name, string $title, bool $admin = false, array $extra = []): array
{
    return array_merge([
        'name' => $name,
        'title' => $title,
        'admin' => $admin,
        'active' => $name
    ], $extra);
}

/** Dữ liệu khởi tạo cho mỗi trang, không chứa mã HTML. */
