<?php
declare(strict_types=1);

/** Kiểm tra dữ liệu tài khoản. */
function validate_users(array $input, ?int $id, ?array $old): array
{
    $errors = [];
    $data = [
        'username' => input_text($input, $errors, 'username', 50),
        'full_name' => input_text($input, $errors, 'full_name', 100),
        'role' => 'admin',
        'is_active' => isset($input['is_active']) ? 1 : 0
    ];
    if (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $data['username'])) {
        $errors['username'] = 'Tên đăng nhập gồm 3–50 chữ/số hoặc dấu . _ -';
    }
    $password = (string) ($input['password'] ?? '');
    if (!$id || $password !== '') {
        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors['password'] = 'Mật khẩu cần từ 8 đến 72 byte.';
        } else {
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }
    }
    if ($id === (int) ($_SESSION['user_id'] ?? 0) && !$data['is_active']) {
        $errors['is_active'] = 'Không thể khóa tài khoản đang đăng nhập.';
    }
    if (
        $id &&
        $old['is_active'] &&
        !$data['is_active'] &&
        (int) query('SELECT COUNT(*) FROM users WHERE is_active=1')->fetchColumn() <= 1
    ) {
        $errors['is_active'] = 'Phải giữ ít nhất một admin hoạt động.';
    }
    return [$data, $errors];
}
