<?php
ini_set('display_errors', '0');

function send($data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($data);
    exit;
}

function fail(string $message, int $code = 400): void
{
    send(['error' => $message], $code);
}

set_exception_handler(function (Throwable $e) {
    error_log($e->getMessage());
    fail('Server error. Check C:\\xampp\\apache\\logs\\error.log', 500);
});

function require_method(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) fail('Method not allowed', 405);
}

function body(): array
{
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

function text($value): string
{
    return is_scalar($value) ? trim((string) $value) : '';
}
