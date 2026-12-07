<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_method('POST');

$in = body();
$name = text($in['name'] ?? '');
$email = strtolower(text($in['email'] ?? ''));
$password = is_string($in['password'] ?? null) ? $in['password'] : '';

if (strlen($name) < 2 || strlen($name) > 100) fail('Enter your name (2 to 100 characters)');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) fail('Enter a valid email address');
if (strlen($password) < 6 || strlen($password) > 72) fail('Password must be 6 to 72 characters');

$check = db()->prepare('SELECT id FROM users WHERE email = ?');
$check->execute([$email]);
if ($check->fetch()) fail('This email is already registered', 409);

$token = bin2hex(random_bytes(32));
db()->prepare("INSERT INTO users (name, email, password, role, token) VALUES (?, ?, ?, 'user', ?)")
    ->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $token]);

send(['token' => $token, 'user' => [
    'id' => (int) db()->lastInsertId(), 'name' => $name, 'email' => $email, 'role' => 'user',
]], 201);
