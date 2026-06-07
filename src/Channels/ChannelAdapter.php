<?php

declare(strict_types=1);

namespace App\Channels;

interface ChannelAdapter
{
    public function code(): string;

    public function name(): string;

    public function fetchProducts(): array;

    public function fetchStockLevels(): array;

    public function fetchPrices(): array;

    public function fetchOrders(): array;
}
