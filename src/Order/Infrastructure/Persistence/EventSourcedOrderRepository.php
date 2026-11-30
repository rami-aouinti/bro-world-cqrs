<?php
declare(strict_types=1);
namespace App\Order\Infrastructure\Persistence;
use App\Order\Domain\{Order, OrderId, EventStore};
use App\Order\Domain\Repository\OrderRepository;
final readonly class EventSourcedOrderRepository implements OrderRepository {
 public function __construct(private EventStore $store) {}
 #[\Override] public function find(OrderId $id): ?Order { $order = $this->store->load($id); return $order->version->value === 0 ? null : $order; }
 #[\Override] public function save(Order $order): void { $this->store->save($order); $order->markCommitted(); }
}
