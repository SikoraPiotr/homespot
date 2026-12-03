<?php

declare(strict_types=1);

function content_file(): string
{
    return app_path('data/site-content.json');
}

function load_content(): array
{
    $raw = file_get_contents(content_file());
    if ($raw === false) {
        throw new RuntimeException('Nie udało się odczytać treści.');
    }

    $data = json_decode($raw, true);
    if (!is_array($data)) {
        throw new RuntimeException('Plik treści jest uszkodzony.');
    }

    return $data;
}

function save_content(array $content): void
{
    $json = json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        throw new RuntimeException('Nie udało się zapisać treści.');
    }

    $file = content_file();
    $tmp = $file . '.tmp';
    if (file_put_contents($tmp, $json . "\n", LOCK_EX) === false) {
        throw new RuntimeException('Nie udało się zapisać treści.');
    }
    if (!rename($tmp, $file)) {
        throw new RuntimeException('Nie udało się podmienić pliku treści.');
    }
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function text_value(mixed $value, int $max, string $label, bool $required = true): string
{
    $text = trim((string) $value);
    if ($required && $text === '') {
        throw new InvalidArgumentException('Uzupełnij pole „' . $label . '”.');
    }
    if (mb_strlen($text) > $max) {
        throw new InvalidArgumentException('Pole „' . $label . '” jest za długie.');
    }
    if (preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', $text) === 1) {
        throw new InvalidArgumentException('Pole „' . $label . '” zawiera niedozwolone znaki.');
    }

    return $text;
}

function lines_value(mixed $value, int $maxLines, int $maxLine, string $label): array
{
    $lines = preg_split('/\R/u', (string) $value) ?: [];
    $clean = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $clean[] = text_value($line, $maxLine, $label);
    }
    if ($clean === []) {
        throw new InvalidArgumentException('Uzupełnij pole „' . $label . '”.');
    }
    if (count($clean) > $maxLines) {
        throw new InvalidArgumentException('Za dużo wierszy w polu „' . $label . '”.');
    }

    return $clean;
}

function internal_path(mixed $value, string $label): string
{
    $path = text_value($value, 180, $label);
    if (!preg_match('#^/[a-z0-9][a-z0-9-]{0,40}$#', $path)) {
        throw new InvalidArgumentException('Adres „' . $label . '” musi zaczynać się od ukośnika.');
    }

    return $path;
}

function https_url(mixed $value, string $label, bool $required = true): string
{
    $url = text_value($value, 400, $label, $required);
    if ($url === '') {
        return '';
    }
    if (!preg_match('#^https://#', $url)) {
        throw new InvalidArgumentException('Adres „' . $label . '” musi zaczynać się od https://.');
    }

    return $url;
}

function media_src(mixed $value, string $label): string
{
    $path = text_value($value, 180, $label);
    if (!preg_match('#^/media/[A-Za-z0-9][A-Za-z0-9._/-]{0,160}$#', $path) || str_contains($path, '..')) {
        throw new InvalidArgumentException('Zdjęcie „' . $label . '” musi wskazywać plik w /media.');
    }

    return $path;
}

function email_value(mixed $value, string $label): string
{
    $email = text_value($value, 180, $label);
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        throw new InvalidArgumentException('Adres „' . $label . '” jest nieprawidłowy.');
    }

    return $email;
}

function list_from_post(array $post, string $key): array
{
    $rows = $post[$key] ?? [];
    return is_array($rows) ? array_values($rows) : [];
}

function site_content(): array
{
    if (is_file(app_path('data/config.local.php'))) {
        require_once __DIR__ . '/db.php';
        return load_content_document();
    }

    return load_content();
}

function persist_content(array $content): void
{
    if (is_file(app_path('data/config.local.php'))) {
        require_once __DIR__ . '/db.php';
        save_content_document($content);
        return;
    }

    save_content($content);
}
