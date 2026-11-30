<?php
declare(strict_types=1);
namespace App\Order\Application\Command;
use App\Order\Domain\{Order, OrderId};
use App\Order\Domain\Repository\OrderRepository;
use App\Order\Domain\ValueObject\CustomerName;
final readonly class PlaceOrderHandler {
 public function __construct(private OrderRepository $repository) {}
 public function __invoke(PlaceOrder $command): void {
  $id = new OrderId($command->id);
  if ($this->repository->find($id) !== null) throw new \DomainException('Order already exists');
  $order = new Order($id); $order->place(new CustomerName($command->customer)); $this->repository->save($order);
 }
}
