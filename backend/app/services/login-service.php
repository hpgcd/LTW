<?php
declare(strict_types=1);

function login_attempt(array $input): ?string
{
    if (time() < ($_SESSION['login_wait_until'] ?? 0)) {
        return 'Bạn đã thử nhiều lần. Vui lòng đợi một phút.';
    }
    $username = trim((string) ($input['username'] ?? ''));
    $password = (string) ($input['password'] ?? '');
    $user = one('SELECT * FROM users WHERE username=?', [$username]);
    if (!$user || !password_verify($password, $user['password_hash']) || !$user['is_active']) {
        $_SESSION['login_failures'] = ($_SESSION['login_failures'] ?? 0) + 1;
        if ($_SESSION['login_failures'] >= 5) {
            $_SESSION['login_wait_until'] = time() + 60;
            $_SESSION['login_failures'] = 0;
        }
        return 'Tên đăng nhập hoặc mật khẩu không đúng, hoặc tài khoản đã bị khóa.';
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    unset($_SESSION['login_failures'], $_SESSION['login_wait_until']);
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return null;
}
