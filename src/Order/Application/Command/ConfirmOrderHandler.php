<?php
declare(strict_types=1);
namespace App\Order\Application\Command;
use App\Order\Domain\{EventStore, OrderId};
final class ConfirmOrderHandler {
 public function __construct(private EventStore $store) {}
 public function __invoke(ConfirmOrder $command): void {
  $order = $this->store->load(new OrderId($command->id));
  $order->confirm();
  $this->store->save($order);
 }
}
