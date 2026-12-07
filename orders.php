<?php
function with_items(array $orders): array
{
    $stmt = db()->prepare(
        'SELECT i.id, i.product_id, i.qty, i.price, p.name, p.image
         FROM order_items i LEFT JOIN products p ON p.id = i.product_id
         WHERE i.order_id = ?'
    );
    foreach ($orders as &$order) {
        $stmt->execute([$order['id']]);
        $order['items'] = $stmt->fetchAll();
    }
    return $orders;
}
