# eCommerce Channel Sync Demo

A PHP 8 + Slim backend demo for synchronizing product, stock, price, and order data across multiple eCommerce channels.

This project is intentionally generic and uses mock channel adapters. It is designed to demonstrate backend integration patterns, retryable sync jobs, database-backed workflows, and clean service structure without using any real marketplace credentials or private business logic.

## What This Demonstrates

- PHP 8 + Slim REST API
- Channel adapter pattern for eCommerce integrations
- Product catalog sync
- Stock synchronization
- Price/deal synchronization
- Order import workflow
- Retryable sync jobs
- Sync run logs and status tracking
- MySQL migrations and seed data
- Docker-based local setup
- PHPUnit tests

## Tech Stack

- PHP 8.2
- Slim Framework
- MySQL
- PDO
- Docker and Docker Compose
- PHPUnit
- Composer

## Supported Demo Channels

The included adapters are mock implementations that return sample data:

- Shopify
- WooCommerce
- eBay
- Walmart

## API Overview

| Method | Endpoint | Purpose |
| --- | --- | --- |
| GET | `/health` | Service health check |
| GET | `/api/channels` | List connected demo channels |
| GET | `/api/products` | List synchronized products |
| POST | `/api/sync/products` | Run product catalog sync |
| POST | `/api/sync/stock` | Run stock sync |
| POST | `/api/sync/prices` | Run price sync |
| POST | `/api/sync/orders` | Run order import |
| GET | `/api/sync-runs` | View sync run history |

## Local Setup

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app php database/migrate.php
docker compose exec app php database/seed.php
```

The API will be available at:

```text
http://localhost:8090
```

## Run Tests

```bash
docker compose exec app composer test
```

## Example Requests

Run product sync:

```bash
curl -X POST http://localhost:8090/api/sync/products
```

List products:

```bash
curl http://localhost:8090/api/products
```

View sync history:

```bash
curl http://localhost:8090/api/sync-runs
```

## Architecture

```text
public/index.php
  -> config/routes.php
  -> Controllers
  -> Jobs
  -> Services
  -> Channels
  -> Repositories
  -> Database
```

The channel layer simulates external marketplace/CMS APIs. Jobs coordinate sync flows, services apply business rules, and repositories handle persistence.

## Notes

This is a demo project for backend portfolio review and local experimentation. All channel data is mock data.
