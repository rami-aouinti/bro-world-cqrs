# Bro World CQRS

Symfony 7.4 / PHP 8.4 DDD, CQRS and Event Sourcing starter.

## Quick start

```sh
docker compose up -d --build --wait
docker compose exec -T api vendor/bin/phpunit
sh scripts/smoke.sh
```

The smoke script expects an unused example UUID (fresh database). API: http://localhost:8000.

## Architecture

```mermaid
flowchart LR
 HTTP --> CB[Command Bus]
 CB --> H[Command Handler]
 H --> A[Order Aggregate]
 A --> ES[(PostgreSQL Event Store)]
 ES --> P[Transactional Projection]
 P --> RM[(Read Model)]
 HTTP --> QB[Query Bus]
 QB --> RM
```

- Domain: aggregate, value object, business invariants and event store port; no Symfony dependency.
- Application: commands and queries with distinct Messenger buses.
- Infrastructure: DBAL event store, HTTP adapters and replay command.
- Event streams are append-only by application convention; stream/version uniqueness implements optimistic concurrency.
- Versioned event type names support future evolution.
- Read model is separate logically, but updated synchronously in the same transaction. This deliberately provides strong local consistency; asynchronous projections, outbox, broker, snapshots, authentication and distributed deployment are extensions, not implemented.
- Aggregates are loaded per command and discarded after saving.
- Replay rebuilds the read model while blocking concurrent event writes.

## API

| Method | Path | Body |
|---|---|---|
| GET | /health | |
| POST | /api/orders | id (UUID), customer |
| POST | /api/orders/{id}/confirm | |
| GET | /api/orders/{id} | |

```sh
docker compose exec -T api php bin/console app:orders:replay
docker compose exec -T db psql -U cqrs -d cqrs -c 'SELECT * FROM order_events ORDER BY stream_id, version'
```

Local development only: PHP built-in server, local credentials, no authentication. First startup resolves Composer dependencies; generate and commit composer.lock before production use. SQL bootstrap runs only when the database volume is first created. No production migration system yet.

CI runs unit tests and HTTP smoke tests including replay. Resetting with docker compose down -v deletes local events and projections permanently.
