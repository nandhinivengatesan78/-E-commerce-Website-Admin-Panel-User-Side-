<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_once __DIR__ . '/../helpers/product.php';
require_method('POST');
require_admin();

$id = (int) (body()['id'] ?? 0);
$stmt = db()->prepare('SELECT image FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) fail('Product not found', 404);

db()->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
remove_image($product['image']);
send(['ok' => true]);
