<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_method('POST');
$user = require_user();

$in = body();
$name = text($in['name'] ?? '');
$phone = text($in['phone'] ?? '');
$address = text($in['address'] ?? '');
if (strlen($name) < 2 || strlen($name) > 100) fail('Enter the receiver name');
if (!preg_match('/^[0-9]{10}$/', $phone)) fail('Phone number must be 10 digits');
if (strlen($address) < 10 || strlen($address) > 500) fail('Enter the full address (10 to 500 characters)');

$wanted = [];
foreach (is_array($in['items'] ?? null) ? $in['items'] : [] as $item) {
    $id = (int) ($item['product_id'] ?? 0);
    $qty = (int) ($item['qty'] ?? 0);
    if ($id < 1 || $qty < 1) fail('Invalid cart item');
    $wanted[$id] = ($wanted[$id] ?? 0) + $qty;
}
if (!$wanted) fail('Your cart is empty');
ksort($wanted);

$pdo = db();
$pdo->beginTransaction();
$find = $pdo->prepare('SELECT name, price, stock FROM products WHERE id = ? FOR UPDATE');
$total = 0;
$lines = [];
foreach ($wanted as $id => $qty) {
    $find->execute([$id]);
    $product = $find->fetch();
    if (!$product) {
        $pdo->rollBack();
        fail('A product in your cart is no longer available. Remove it and try again', 409);
    }
    if ($product['stock'] < $qty) {
        $pdo->rollBack();
        fail("Only {$product['stock']} left of {$product['name']}", 409);
    }
    // The price always comes from the database, never from the browser.
    $total += $product['price'] * $qty;
    $lines[] = [$id, $qty, $product['price']];
}

$pdo->prepare('INSERT INTO orders (user_id, total, name, phone, address) VALUES (?, ?, ?, ?, ?)')
    ->execute([$user['id'], $total, $name, $phone, $address]);
$orderId = (int) $pdo->lastInsertId();

$addItem = $pdo->prepare('INSERT INTO order_items (order_id, product_id, qty, price) VALUES (?, ?, ?, ?)');
$reduce = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
foreach ($lines as [$id, $qty, $price]) {
    $addItem->execute([$orderId, $id, $qty, $price]);
    $reduce->execute([$qty, $id]);
}
$pdo->commit();
send(['order_id' => $orderId, 'total' => $total], 201);
