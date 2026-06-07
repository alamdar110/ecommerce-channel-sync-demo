<?php

declare(strict_types=1);

use App\Controllers\ChannelController;
use App\Controllers\HealthController;
use App\Controllers\ProductController;
use App\Controllers\SyncController;
use Slim\App;

return function (App $app): void {
    $app->get('/health', [HealthController::class, 'show']);
    $app->get('/api/channels', [ChannelController::class, 'index']);
    $app->get('/api/products', [ProductController::class, 'index']);
    $app->post('/api/sync/products', [SyncController::class, 'products']);
    $app->post('/api/sync/stock', [SyncController::class, 'stock']);
    $app->post('/api/sync/prices', [SyncController::class, 'prices']);
    $app->post('/api/sync/orders', [SyncController::class, 'orders']);
    $app->get('/api/sync-runs', [SyncController::class, 'history']);
};
