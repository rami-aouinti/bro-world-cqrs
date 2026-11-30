#!/bin/sh
set -eu
base=http://localhost:8000
id=12345678-1234-1234-1234-123456789abc
curl --retry 20 --retry-connrefused --retry-delay 1 -fsS "$base/health"
curl -fsS -X POST "$base/api/orders" -H 'Content-Type: application/json' -d "{\"id\":\"$id\",\"customer\":\"Alice\"}"
curl -fsS -X POST "$base/api/orders/$id/confirm"
curl -fsS "$base/api/orders/$id" | grep '"status":"confirmed"'
docker compose exec -T api php bin/console app:orders:replay
curl -fsS "$base/api/orders/$id" | grep '"status":"confirmed"'
