<?php

declare(strict_types=1);

$config = require dirname(__DIR__) . '/data/config.local.php';
$db = $config['db'];
$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=utf8mb4',
    $db['host'],
    $db['name'],
);

$pdo = new PDO($dsn, $db['user'], $db['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS site_content (
        id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
        document JSON NOT NULL,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

$json = file_get_contents(dirname(__DIR__) . '/data/site-content.json');
if ($json === false) {
    fwrite(STDERR, "Brak pliku tresci.\n");
    exit(1);
}

json_decode($json, true, 512, JSON_THROW_ON_ERROR);

$statement = $pdo->prepare(
    'INSERT INTO site_content (id, document) VALUES (1, :document)
     ON DUPLICATE KEY UPDATE document = VALUES(document)'
);
$statement->execute(['document' => $json]);

$title = $pdo->query("SELECT JSON_UNQUOTE(JSON_EXTRACT(document, '$.meta.title')) FROM site_content WHERE id = 1")->fetchColumn();
echo "seed-ok title={$title}\n";
