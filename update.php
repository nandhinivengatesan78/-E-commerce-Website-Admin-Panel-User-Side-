<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_once __DIR__ . '/../helpers/product.php';
require_method('POST');
require_admin();

$id = (int) ($_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT image FROM products WHERE id = ?');
$stmt->execute([$id]);
$current = $stmt->fetch();
if (!$current) fail('Product not found', 404);

$values = product_input();
$new = save_image();

db()->prepare('UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, stock = ?, image = ? WHERE id = ?')
    ->execute([...$values, $new ?? $current['image'], $id]);
if ($new) remove_image($current['image']);
send(['id' => $id]);
