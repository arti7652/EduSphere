<?php
declare(strict_types=1);

session_start();
require_once dirname(__DIR__) . '/config.php';

if (empty($_SESSION['user'])) {
    header('Location: ../index.php?page=login');
    exit;
}

function clean(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(24));
}

function verify_token(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Invalid security token.');
    }
}

function go(string $location): never
{
    header('Location: ' . $location);
    exit;
}

