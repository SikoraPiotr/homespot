<?php

declare(strict_types=1);

$candidates = [
    __DIR__ . '/app/bootstrap.php',
    dirname(__DIR__) . '/app/bootstrap.php',
    dirname(__DIR__) . '/php-app/app/bootstrap.php',
];

$bootstrap = null;
foreach ($candidates as $candidate) {
    if (is_file($candidate)) {
        $bootstrap = $candidate;
        break;
    }
}

if ($bootstrap === null) {
    http_response_code(500);
    echo 'Brak aplikacji.';
    exit;
}

$appDir = dirname($bootstrap);
require $bootstrap;
require $appDir . '/content.php';
require $appDir . '/auth.php';
require $appDir . '/pages.php';
require $appDir . '/admin.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = rtrim((string) $path, '/');
if ($path === '') {
    $path = '/';
}

try {
    if ($path === '/admin/login' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        admin_login_post();
    } elseif ($path === '/admin/logout') {
        admin_logout();
    } elseif ($path === '/admin/login') {
        admin_login_page();
    } elseif ($path === '/admin' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        admin_save();
    } elseif ($path === '/admin') {
        admin_page();
    } elseif ($path === '/kontakt' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        contact_post();
    } else {
        render_public($path);
    }
} catch (Throwable $error) {
    http_response_code(500);
    echo e($error->getMessage());
}
