<?php
declare(strict_types=1);

function csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_check(): void
{
    if (
        !hash_equals(csrf(), (string) ($_POST['_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')))
    ) {
        throw new DomainException('Phiên gửi biểu mẫu không hợp lệ. Vui lòng tải lại trang.');
    }
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $user = one('SELECT id,username,full_name,role,is_active FROM users WHERE id=?', [
        (int) $_SESSION['user_id']
    ]);
    if (!$user || !$user['is_active']) {
        unset($_SESSION['user_id']);
        return null;
    }
    return $user;
}

function is_admin(): bool
{
    return current_user() !== null;
}

function require_admin(bool $json = false): array
{
    $user = current_user();
    if ($user) {
        return $user;
    }
    if ($json) {
        json_response(['ok' => false, 'message' => 'Vui lòng đăng nhập admin.'], 401);
    }
    header('Location: ' . url('admin/login'));
    exit();
}
