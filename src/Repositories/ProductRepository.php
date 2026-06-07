<?php

declare(strict_types=1);

namespace App\Repositories;

class ProductRepository extends BaseRepository
{
    public function all(): array
    {
        return $this->pdo
            ->query('SELECT * FROM products ORDER BY updated_at DESC, id DESC')
            ->fetchAll();
    }

    public function upsert(string $channel, array $product): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO products (channel, sku, name, stock, regular_price, deal_price)
             VALUES (:channel, :sku, :name, :stock, :regular_price, :deal_price)
             ON DUPLICATE KEY UPDATE
                name = VALUES(name),
                stock = VALUES(stock),
                regular_price = VALUES(regular_price),
                deal_price = VALUES(deal_price),
                updated_at = CURRENT_TIMESTAMP'
        );
        $stmt->execute([
            'channel' => $channel,
            'sku' => $product['sku'],
            'name' => $product['name'],
            'stock' => $product['stock'],
            'regular_price' => $product['regular_price'],
            'deal_price' => $product['deal_price'],
        ]);
    }

    public function updateStock(string $channel, string $sku, int $quantity): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE products SET stock = :stock, updated_at = CURRENT_TIMESTAMP WHERE channel = :channel AND sku = :sku'
        );
        $stmt->execute(['stock' => $quantity, 'channel' => $channel, 'sku' => $sku]);
    }

    public function updatePrices(string $channel, array $price): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE products SET regular_price = :regular_price, deal_price = :deal_price, updated_at = CURRENT_TIMESTAMP WHERE channel = :channel AND sku = :sku'
        );
        $stmt->execute([
            'regular_price' => $price['regular_price'],
            'deal_price' => $price['deal_price'],
            'channel' => $channel,
            'sku' => $price['sku'],
        ]);
    }
}
