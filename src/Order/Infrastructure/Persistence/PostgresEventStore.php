<?php
declare(strict_types=1);
namespace App\Order\Infrastructure\Persistence;
use App\Order\Domain\{Order, OrderId, EventStore, ConcurrencyConflict};
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
final class PostgresEventStore implements EventStore {
 public function __construct(private Connection $db) {}
 public function load(OrderId $id): Order {
  $rows = $this->db->fetchAllAssociative('SELECT event_type, payload FROM order_events WHERE stream_id = ? ORDER BY version', [$id->value]);
  return Order::reconstitute($id, array_map(fn($r)=>['type'=>$r['event_type'],'payload'=>json_decode($r['payload'], true, 512, JSON_THROW_ON_ERROR)], $rows));
 }
 public function save(Order $order): void {
  try {
   $this->db->transactional(function () use ($order): void {
    $version = $order->expectedVersion();
    foreach ($order->pending() as $event) {
     ++$version;
     $this->db->executeStatement('INSERT INTO order_events(stream_id, version, event_type, payload) VALUES (?, ?, ?, CAST(? AS jsonb))', [$order->id->value, $version, $event['type'], json_encode($event['payload'], JSON_THROW_ON_ERROR)]);
     $this->project($order->id->value, $version, $event['type'], $event['payload']);
    }
   });
  } catch (UniqueConstraintViolationException $e) { throw new ConcurrencyConflict('Concurrent modification', 0, $e); }
 }
 private function project(string $id, int $version, string $type, array $payload): void {
  match($type) {
   'order.placed.v1' => $this->db->executeStatement("INSERT INTO order_read_model(id, customer, status, version) VALUES (?, ?, 'placed', ?) ON CONFLICT (id) DO UPDATE SET customer=EXCLUDED.customer,status=EXCLUDED.status,version=EXCLUDED.version WHERE order_read_model.version < EXCLUDED.version", [$id,$payload['customer'],$version]),
   'order.confirmed.v1' => $this->db->executeStatement("UPDATE order_read_model SET status='confirmed', version=? WHERE id=? AND version < ?", [$version,$id,$version]),
   default => throw new \UnexpectedValueException('Unknown event')
  };
 }
 public function replay(): void {
  $this->db->transactional(function (): void {
   $this->db->executeStatement('LOCK TABLE order_events IN SHARE MODE');
   $this->db->executeStatement('TRUNCATE order_read_model');
   foreach ($this->db->iterateAssociative('SELECT * FROM order_events ORDER BY stream_id, version') as $row) {
    $this->project($row['stream_id'], (int)$row['version'], $row['event_type'], json_decode($row['payload'], true, 512, JSON_THROW_ON_ERROR));
   }
  });
 }
}
