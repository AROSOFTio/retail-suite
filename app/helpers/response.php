<?php
declare(strict_types=1);

function json($data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function redirect(string $url, int $status = 302): void
{
    header("Location: {$url}", true, $status);
    exit;
}

function back(): void
{
    $target = $_SERVER['HTTP_REFERER'] ?? '/';
    redirect($target);
}
