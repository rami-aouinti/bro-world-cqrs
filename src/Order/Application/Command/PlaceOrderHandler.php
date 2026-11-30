<?php
declare(strict_types=1);
namespace App\Order\Application\Command;
use App\Order\Domain\{EventStore, OrderId};
final class PlaceOrderHandler {
 public function __construct(private EventStore $store) {}
 public function __invoke(PlaceOrder $command): void {
  $order = $this->store->load(new OrderId($command->id));
  $order->place($command->customer);
  $this->store->save($order);
 }
}
