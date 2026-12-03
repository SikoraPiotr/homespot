<?php

declare(strict_types=1);

function db(): PDO
{
    static $pdo;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $file = app_path('data/config.local.php');
    if (!is_file($file)) {
        throw new RuntimeException('Brak konfiguracji bazy.');
    }

    $config = require $file;
    $db = $config['db'] ?? null;
    if (!is_array($db)) {
        throw new RuntimeException('Konfiguracja bazy jest niekompletna.');
    }

    $pdo = new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $db['host'], $db['name']),
        (string) $db['user'],
        (string) $db['pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ],
    );

    return $pdo;
}

function load_content_document(): array
{
    $json = db()->query('SELECT document FROM site_content WHERE id = 1')->fetchColumn();
    if (!is_string($json) || $json === '') {
        throw new RuntimeException('Baza nie ma treści strony.');
    }

    $data = json_decode($json, true);
    if (!is_array($data)) {
        throw new RuntimeException('Treść w bazie jest uszkodzona.');
    }

    return $data;
}

function save_content_document(array $content): void
{
    $json = json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        throw new RuntimeException('Nie udało się zapisać treści.');
    }

    $statement = db()->prepare(
        'INSERT INTO site_content (id, document) VALUES (1, :document)
         ON DUPLICATE KEY UPDATE document = VALUES(document)'
    );
    $statement->execute(['document' => $json]);
}
