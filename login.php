<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_method('POST');

$in = body();
$email = strtolower(text($in['email'] ?? ''));
$password = is_string($in['password'] ?? null) ? $in['password'] : '';
if ($email === '' || $password === '') fail('Email and password are required');

$stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();
if (!$user || !password_verify($password, $user['password'])) fail('Wrong email or password', 401);

$token = bin2hex(random_bytes(32));
db()->prepare('UPDATE users SET token = ? WHERE id = ?')->execute([$token, $user['id']]);

send(['token' => $token, 'user' => [
    'id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role'],
]]);
