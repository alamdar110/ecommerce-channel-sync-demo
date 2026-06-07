<?php

declare(strict_types=1);

namespace Tests;

use App\Channels\MockChannelAdapter;
use App\Jobs\SyncJobRunner;
use App\Services\ChannelRegistry;
use App\Services\SyncService;
use PHPUnit\Framework\TestCase;

final class SyncJobRunnerTest extends TestCase
{
    public function testItRunsProductSyncForAllChannels(): void
    {
        $registry = $this->createMock(ChannelRegistry::class);
        $registry->method('all')->willReturn([
            new MockChannelAdapter('shopify', 'Shopify', [
                [
                    'sku' => 'SH-001',
                    'name' => 'Demo Product',
                    'stock' => 10,
                    'regular_price' => 20.00,
                    'deal_price' => 18.00,
                ],
            ]),
        ]);

        $sync = $this->createMock(SyncService::class);
        $sync->expects($this->once())
            ->method('runForChannel')
            ->with('products')
            ->willReturn(1);

        $runner = new SyncJobRunner($registry, $sync);
        $result = $runner->run('products');

        $this->assertSame('products', $result['type']);
        $this->assertSame(1, $result['total_records']);
        $this->assertSame('completed', $result['channels'][0]['status']);
    }
}
