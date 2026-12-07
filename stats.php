<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_method('GET');
require_admin();

$one = fn (string $sql) => db()->query($sql)->fetchColumn();
send([
    'products' => (int) $one('SELECT COUNT(*) FROM products'),
    'orders' => (int) $one('SELECT COUNT(*) FROM orders'),
    'users' => (int) $one("SELECT COUNT(*) FROM users WHERE role = 'user'"),
    'revenue' => (float) $one("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'Cancelled'"),
    'latest' => db()->query(
        'SELECT o.id, o.total, o.status, o.created_at, u.name AS customer
         FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.id DESC LIMIT 5'
    )->fetchAll(),
]);
