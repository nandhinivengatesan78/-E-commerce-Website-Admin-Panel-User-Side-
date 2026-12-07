<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_once __DIR__ . '/../helpers/orders.php';
require_method('GET');
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$status = text($_GET['status'] ?? '');
$stmt = db()->prepare(
    "SELECT o.*, u.name AS customer, u.email FROM orders o
     JOIN users u ON u.id = o.user_id
     WHERE (? = 0 OR o.id = ?) AND (? = '' OR o.status = ?)
     ORDER BY o.id DESC"
);
$stmt->execute([$id, $id, $status, $status]);
send(with_items($stmt->fetchAll()));
