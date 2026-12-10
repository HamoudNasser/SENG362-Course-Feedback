<?php
declare(strict_types=1);

function e(string|int $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function screen(string $view, string $heading, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require __DIR__ . '/views/layout.php';
}

function go(string $target = 'index.php'): void
{
    header('Location: ' . $target, true, 303);
    exit;
}

function csrfField(): void
{
    echo '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function field(string $key): string
{
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}

function message(int $status, string $text): void
{
    http_response_code($status);
    screen('message', 'Request unavailable', ['text' => $text]);
    exit;
}
