<?php

declare(strict_types=1);

function csrf_token(): string
{
    if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function require_csrf(): void
{
    $sent = (string) ($_POST['csrf'] ?? '');
    $known = (string) ($_SESSION['csrf'] ?? '');
    if ($sent === '' || $known === '' || !hash_equals($known, $sent)) {
        throw new RuntimeException('Sesja wygasła. Odśwież stronę i spróbuj ponownie.');
    }
}

function admin_logged_in(): bool
{
    return ($_SESSION['admin'] ?? false) === true;
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        header('Location: /admin/login', true, 302);
        exit;
    }
}

function verify_password(string $password): bool
{
    $stored = config()['password'] ?? null;
    if (!is_array($stored)) {
        return false;
    }

    $salt = base64_decode((string) ($stored['salt'] ?? ''), true);
    $hash = base64_decode((string) ($stored['hash'] ?? ''), true);
    $iterations = (int) ($stored['iterations'] ?? 0);
    if ($salt === false || $hash === false || $iterations < 100000) {
        return false;
    }

    $check = hash_pbkdf2('sha256', $password, $salt, $iterations, 32, true);

    return hash_equals($hash, $check);
}

function attempt_login(string $user, string $password): bool
{
    $fails = (int) ($_SESSION['login_fails'] ?? 0);
    if ($fails >= 8) {
        sleep(2);
    }

    $expected = (string) (config()['user'] ?? 'admin');
    $ok = hash_equals($expected, $user) && verify_password($password);
    if (!$ok) {
        $_SESSION['login_fails'] = $fails + 1;
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin'] = true;
    $_SESSION['login_fails'] = 0;
    unset($_SESSION['csrf']);

    return true;
}

function logout_admin(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
