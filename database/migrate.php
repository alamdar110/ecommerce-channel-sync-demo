<?php

declare(strict_types=1);

use App\Database\Connection;

require __DIR__ . '/../vendor/autoload.php';

Dotenv\Dotenv::createImmutable(dirname(__DIR__))->safeLoad();
$pdo = (new Connection($_ENV))->pdo();

$pdo->exec(file_get_contents(__DIR__ . '/migrations/001_create_channel_sync_tables.sql'));

echo "Migrations completed.\n";
