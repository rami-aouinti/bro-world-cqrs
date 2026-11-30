<?php
declare(strict_types=1);
namespace App\Order\Domain;
interface EventStore {
 public function load(OrderId $id): Order;
 public function save(Order $order): void;
}
