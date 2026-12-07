<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_method('POST');
require_admin();

$in = body();
$id = (int) ($in['id'] ?? 0);
$status = text($in['status'] ?? '');
if (!in_array($status, ['Pending', 'Shipped', 'Delivered', 'Cancelled'], true)) fail('Invalid status');

$pdo = db();
$pdo->beginTransaction();
$stmt = $pdo->prepare('SELECT status FROM orders WHERE id = ? FOR UPDATE');
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) {
    $pdo->rollBack();
    fail('Order not found', 404);
}

// Cancelling returns the stock; re-opening a cancelled order takes it again.
$was = $order['status'] === 'Cancelled';
$now = $status === 'Cancelled';
if ($was !== $now) {
    $items = $pdo->prepare('SELECT product_id, qty FROM order_items WHERE order_id = ? AND product_id IS NOT NULL ORDER BY product_id');
    $items->execute([$id]);
    $change = $pdo->prepare('UPDATE products SET stock = stock + ? WHERE id = ? AND CAST(stock AS SIGNED) + ? >= 0');
    foreach ($items->fetchAll() as $item) {
        $delta = $now ? $item['qty'] : -$item['qty'];
        $change->execute([$delta, $item['product_id'], $delta]);
        if ($change->rowCount() === 0) {
            $pdo->rollBack();
            fail('Not enough stock to re-open this order', 409);
        }
    }
}
$pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$status, $id]);
$pdo->commit();
send(['ok' => true]);
