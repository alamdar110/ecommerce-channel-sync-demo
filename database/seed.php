<?php

declare(strict_types=1);

use App\Database\Connection;

require __DIR__ . '/../vendor/autoload.php';

Dotenv\Dotenv::createImmutable(dirname(__DIR__))->safeLoad();
$pdo = (new Connection($_ENV))->pdo();

$pdo->exec("INSERT IGNORE INTO channels (code, name) VALUES
    ('shopify', 'Shopify'),
    ('woocommerce', 'WooCommerce'),
    ('ebay', 'eBay'),
    ('walmart', 'Walmart')
");

echo "Seed data inserted.\n";
