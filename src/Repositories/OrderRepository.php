<?php

declare(strict_types=1);

namespace App\Repositories;

class OrderRepository extends BaseRepository
{
    public function upsert(array $order): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO orders (external_order_id, channel, sku, quantity)
             VALUES (:external_order_id, :channel, :sku, :quantity)
             ON DUPLICATE KEY UPDATE quantity = VALUES(quantity), updated_at = CURRENT_TIMESTAMP'
        );
        $stmt->execute([
            'external_order_id' => $order['external_order_id'],
            'channel' => $order['channel'],
            'sku' => $order['sku'],
            'quantity' => $order['quantity'],
        ]);
    }
}
