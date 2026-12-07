<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_method('GET');

$stmt = db()->prepare(
    'SELECT p.*, c.name AS category FROM products p
     JOIN categories c ON c.id = p.category_id WHERE p.id = ?'
);
$stmt->execute([(int) ($_GET['id'] ?? 0)]);
$product = $stmt->fetch();
if (!$product) fail('Product not found', 404);
send($product);
