<?php

declare(strict_types=1);

namespace App\Services;

use App\Channels\ChannelAdapter;
use App\Channels\MockChannelAdapter;

class ChannelRegistry
{
    /** @return ChannelAdapter[] */
    public function all(): array
    {
        return [
            new MockChannelAdapter('shopify', 'Shopify', $this->products('SH')),
            new MockChannelAdapter('woocommerce', 'WooCommerce', $this->products('WC')),
            new MockChannelAdapter('ebay', 'eBay', $this->products('EB')),
            new MockChannelAdapter('walmart', 'Walmart', $this->products('WM')),
        ];
    }

    private function products(string $prefix): array
    {
        return [
            [
                'sku' => "{$prefix}-TSHIRT-001",
                'name' => 'Classic T-Shirt',
                'stock' => 28,
                'regular_price' => 29.99,
                'deal_price' => 24.99,
            ],
            [
                'sku' => "{$prefix}-HOODIE-002",
                'name' => 'Everyday Hoodie',
                'stock' => 12,
                'regular_price' => 59.99,
                'deal_price' => 49.99,
            ],
            [
                'sku' => "{$prefix}-CAP-003",
                'name' => 'Logo Cap',
                'stock' => 42,
                'regular_price' => 19.99,
                'deal_price' => 17.99,
            ],
        ];
    }
}
