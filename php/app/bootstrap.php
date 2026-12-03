<?php

declare(strict_types=1);

const APP_ROOT = __DIR__ . '/..';

function app_path(string $path = ''): string
{
    return APP_ROOT . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function public_path(): string
{
    // The web root is whichever directory Apache actually serves.
    // On the server that is the folder with index.php. A nested "public"
    // directory must not win, or uploads land outside the site.
    $candidates = [
        APP_ROOT,
        app_path('public'),
        app_path('public_html'),
        dirname(APP_ROOT) . '/public_html',
    ];

    foreach ($candidates as $candidate) {
        if (is_file($candidate . '/index.php')) {
            return $candidate;
        }
    }

    return app_path('public');
}

function media_path(): string
{
    $path = public_path() . '/media';
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }

    return $path;
}

function config(): array
{
    static $config;

    if ($config === null) {
        $file = app_path('data/config.php');
        if (!is_file($file)) {
            throw new RuntimeException('Brak pliku data/config.php.');
        }
        $loaded = require $file;
        if (!is_array($loaded)) {
            throw new RuntimeException('Konfiguracja panelu jest nieprawidłowa.');
        }
        $config = $loaded;
    }

    return $config;
}

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    session_name('homespot_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $secure,
    ]);
    session_start();
}

if (PHP_SAPI !== 'cli') {
    start_session();
}
