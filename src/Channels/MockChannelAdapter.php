<?php

declare(strict_types=1);

namespace App\Channels;

final class MockChannelAdapter implements ChannelAdapter
{
    public function __construct(
        private readonly string $code,
        private readonly string $name,
        private readonly array $products
    ) {
    }

    public function code(): string
    {
        return $this->code;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function fetchProducts(): array
    {
        return $this->products;
    }

    public function fetchStockLevels(): array
    {
        return array_map(fn ($product) => [
            'sku' => $product['sku'],
            'quantity' => $product['stock'],
        ], $this->products);
    }

    public function fetchPrices(): array
    {
        return array_map(fn ($product) => [
            'sku' => $product['sku'],
            'regular_price' => $product['regular_price'],
            'deal_price' => $product['deal_price'],
        ], $this->products);
    }

    public function fetchOrders(): array
    {
        return array_map(fn ($product) => [
            'external_order_id' => strtoupper($this->code) . '-' . $product['sku'],
            'sku' => $product['sku'],
            'quantity' => 1,
            'channel' => $this->code,
        ], array_slice($this->products, 0, 2));
    }
}
