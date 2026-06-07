<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\ChannelRegistry;
use App\Services\SyncService;
use InvalidArgumentException;
use Throwable;

final class SyncJobRunner
{
    private const TYPES = ['products', 'stock', 'prices', 'orders'];

    public function __construct(
        private readonly ChannelRegistry $channels,
        private readonly SyncService $sync
    ) {
    }

    public function run(string $type): array
    {
        if (!in_array($type, self::TYPES, true)) {
            throw new InvalidArgumentException('Unsupported sync type.');
        }

        $summary = ['type' => $type, 'channels' => [], 'total_records' => 0];

        foreach ($this->channels->all() as $channel) {
            try {
                $count = $this->sync->runForChannel($type, $channel);
                $summary['channels'][] = [
                    'channel' => $channel->code(),
                    'status' => 'completed',
                    'records' => $count,
                ];
                $summary['total_records'] += $count;
            } catch (Throwable $exception) {
                $summary['channels'][] = [
                    'channel' => $channel->code(),
                    'status' => 'failed',
                    'error' => $exception->getMessage(),
                ];
            }
        }

        return $summary;
    }
}
