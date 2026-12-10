<?php
declare(strict_types=1);
require __DIR__ . '/app/helpers.php';
require __DIR__ . '/app/repository.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$action = is_string($_GET['action'] ?? null) ? $_GET['action'] : 'dashboard';
$method = $_SERVER['REQUEST_METHOD'];

if (!isset($_SESSION['student_id']) && $action !== 'login') {
    go('index.php?action=login');
}
if ($method === 'POST' && !hash_equals($_SESSION['csrf'], field('csrf'))) {
    message(403, 'This form has expired. Open the page again before submitting.');
}

try {
    require __DIR__ . '/app/controller.php';
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    message(503, 'The database is unavailable. Check the database setup and try again.');
}
