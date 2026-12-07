<?php
function bearer_token(): string
{
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (!$header && function_exists('getallheaders')) {
        $headers = array_change_key_case(getallheaders(), CASE_LOWER);
        $header = $headers['authorization'] ?? '';
    }
    return preg_match('/^Bearer\s+([a-f0-9]{64})$/i', $header, $m) ? $m[1] : '';
}

function require_user(): array
{
    $token = bearer_token();
    if ($token === '') fail('Please log in', 401);
    $stmt = db()->prepare('SELECT id, name, email, role FROM users WHERE token = ?');
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    if (!$user) fail('Session expired. Please log in again', 401);
    return $user;
}

function require_admin(): array
{
    $user = require_user();
    if ($user['role'] !== 'admin') fail('Admin access only', 403);
    return $user;
}
