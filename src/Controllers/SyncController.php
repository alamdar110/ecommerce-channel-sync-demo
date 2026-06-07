<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Jobs\SyncJobRunner;
use App\Repositories\SyncRunRepository;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class SyncController
{
    public function __construct(
        private readonly SyncJobRunner $runner,
        private readonly SyncRunRepository $syncRuns
    ) {
    }

    public function products(Request $request, Response $response): Response
    {
        return $this->json($response, $this->runner->run('products'));
    }

    public function stock(Request $request, Response $response): Response
    {
        return $this->json($response, $this->runner->run('stock'));
    }

    public function prices(Request $request, Response $response): Response
    {
        return $this->json($response, $this->runner->run('prices'));
    }

    public function orders(Request $request, Response $response): Response
    {
        return $this->json($response, $this->runner->run('orders'));
    }

    public function history(Request $request, Response $response): Response
    {
        return $this->json($response, $this->syncRuns->latest());
    }

    private function json(Response $response, mixed $payload): Response
    {
        $response->getBody()->write(json_encode($payload, JSON_THROW_ON_ERROR));
        return $response->withHeader('Content-Type', 'application/json');
    }
}
