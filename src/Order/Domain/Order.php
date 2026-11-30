<?php
declare(strict_types=1);
namespace App\Order\Domain;
final class Order {
 private int $version = 0;
 private string $status = 'new';
 private array $pending = [];
 public function __construct(public readonly OrderId $id) {}
 public static function reconstitute(OrderId $id, array $events): self {
  $order = new self($id);
  foreach ($events as $event) { $order->apply($event); }
  return $order;
 }
 public function place(string $customer): void {
  if ($this->status !== 'new') throw new \DomainException('Order already exists');
  if (trim($customer) === '' || strlen($customer) > 200) throw new \InvalidArgumentException('Invalid customer');
  $this->record(['type'=>'order.placed.v1','payload'=>['customer'=>$customer]]);
 }
 public function confirm(): void {
  if ($this->status !== 'placed') throw new \DomainException('Only placed orders can be confirmed');
  $this->record(['type'=>'order.confirmed.v1','payload'=>[]]);
 }
 private function record(array $event): void { $this->apply($event); $this->pending[] = $event; }
 private function apply(array $event): void {
  $this->status = match($event['type']) {
   'order.placed.v1' => 'placed', 'order.confirmed.v1' => 'confirmed',
   default => throw new \UnexpectedValueException('Unknown event type')
  };
  ++$this->version;
 }
 public function pending(): array { return $this->pending; }
 public function expectedVersion(): int { return $this->version - count($this->pending); }
 public function status(): string { return $this->status; }
}
