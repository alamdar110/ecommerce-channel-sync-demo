<?php

declare(strict_types=1);

namespace App\Repositories;

class SyncRunRepository extends BaseRepository
{
    public function start(string $type, string $channel): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO sync_runs (sync_type, channel, status) VALUES (:sync_type, :channel, :status)'
        );
        $stmt->execute([
            'sync_type' => $type,
            'channel' => $channel,
            'status' => 'running',
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function complete(int $id, int $records): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE sync_runs SET status = :status, records_processed = :records, finished_at = CURRENT_TIMESTAMP WHERE id = :id'
        );
        $stmt->execute(['id' => $id, 'status' => 'completed', 'records' => $records]);
    }

    public function latest(): array
    {
        return $this->pdo
            ->query('SELECT * FROM sync_runs ORDER BY id DESC LIMIT 50')
            ->fetchAll();
    }
}
