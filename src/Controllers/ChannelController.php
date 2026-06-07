<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\ChannelRegistry;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class ChannelController
{
    public function __construct(private readonly ChannelRegistry $channels)
    {
    }

    public function index(Request $request, Response $response): Response
    {
        $payload = array_map(
            fn ($adapter) => ['code' => $adapter->code(), 'name' => $adapter->name()],
            $this->channels->all()
        );

        $response->getBody()->write(json_encode($payload, JSON_THROW_ON_ERROR));
        return $response->withHeader('Content-Type', 'application/json');
    }
}
