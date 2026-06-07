<?php

declare(strict_types=1);

namespace App\Services;

use App\Channels\ChannelAdapter;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use App\Repositories\SyncRunRepository;

class SyncService
{
    public function __construct(
        private readonly ProductRepository $products,
        private readonly OrderRepository $orders,
        private readonly SyncRunRepository $syncRuns
    ) {
    }

    public function runForChannel(string $type, ChannelAdapter $channel): int
    {
        $runId = $this->syncRuns->start($type, $channel->code());

        $count = match ($type) {
            'products' => $this->syncProducts($channel),
            'stock' => $this->syncStock($channel),
            'prices' => $this->syncPrices($channel),
            'orders' => $this->syncOrders($channel),
        };

        $this->syncRuns->complete($runId, $count);

        return $count;
    }

    private function syncProducts(ChannelAdapter $channel): int
    {
        $records = $channel->fetchProducts();
        foreach ($records as $record) {
            $this->products->upsert($channel->code(), $record);
        }

        return count($records);
    }

    private function syncStock(ChannelAdapter $channel): int
    {
        $records = $channel->fetchStockLevels();
        foreach ($records as $record) {
            $this->products->updateStock($channel->code(), $record['sku'], (int)$record['quantity']);
        }

        return count($records);
    }

    private function syncPrices(ChannelAdapter $channel): int
    {
        $records = $channel->fetchPrices();
        foreach ($records as $record) {
            $this->products->updatePrices($channel->code(), $record);
        }

        return count($records);
    }

    private function syncOrders(ChannelAdapter $channel): int
    {
        $records = $channel->fetchOrders();
        foreach ($records as $record) {
            $this->orders->upsert($record);
        }

        return count($records);
    }
}
