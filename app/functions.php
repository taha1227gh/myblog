<?php

function config(string $key, mixed $default = null): mixed
{
    global $config;

    $value = $config;

    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }

        $value = $value[$part];
    }

    return $value;
}

function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim(config('app.url'), '/') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function current_lang(): string
{
    return $_SESSION['lang'] ?? config('app.default_lang', 'fa');
}

function text_dir(): string
{
    return current_lang() === 'fa' ? 'rtl' : 'ltr';
}

function opposite_lang(): string
{
    return current_lang() === 'fa' ? 'en' : 'fa';
}

function t(string $key): string
{
    static $loadedLang = null;
    static $translations = [];

    $lang = current_lang();

    if ($loadedLang !== $lang) {
        $file = BASE_PATH . '/app/lang/' . $lang . '.php';

        if (!file_exists($file)) {
            $file = BASE_PATH . '/app/lang/fa.php';
        }

        $translations = require $file;
        $loadedLang = $lang;
    }

    return $translations[$key] ?? $key;
}

function lang_url(string $lang): string
{
    $query = $_GET;
    $query['lang'] = $lang;

    $path = strtok($_SERVER['REQUEST_URI'], '?');

    return $path . '?' . http_build_query($query);
}

function localized(array $row, string $field): string
{
    $lang = current_lang();

    $value = $row[$field . '_' . $lang] ?? '';

    if ($value !== '') {
        return $value;
    }

    return $row[$field . '_fa'] ?? '';
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    $postedToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($sessionToken, $postedToken)) {
        http_response_code(419);
        exit('Invalid request.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash_messages'][] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flashes(): array
{
    $messages = $_SESSION['flash_messages'] ?? [];

    unset($_SESSION['flash_messages']);

    return $messages;
}

function old(string $key, string $default = ''): string
{
    return $_SESSION['old'][$key] ?? $default;
}

function set_old(array $data): void
{
    $_SESSION['old'] = $data;
}

function clear_old(): void
{
    unset($_SESSION['old']);
}

function excerpt(string $text, int $limit = 160): string
{
    $clean = trim(strip_tags($text));

    if (mb_strlen($clean) <= $limit) {
        return $clean;
    }

    return mb_substr($clean, 0, $limit) . '...';
}

function active_class(string $page): string
{
    $currentPath = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

    return $currentPath === $page ? 'is-active' : '';
}
