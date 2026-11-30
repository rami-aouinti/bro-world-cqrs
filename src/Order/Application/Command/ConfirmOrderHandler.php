<?php
declare(strict_types=1);
namespace App\Order\Application\Command;
use App\Order\Domain\OrderId;
use App\Order\Domain\Repository\OrderRepository;
final readonly class ConfirmOrderHandler {
 public function __construct(private OrderRepository $repository) {}
 public function __invoke(ConfirmOrder $command): void {
  $order = $this->repository->find(new OrderId($command->id)) ?? throw new \DomainException('Order does not exist');
  $order->confirm(); $this->repository->save($order);
 }
}
