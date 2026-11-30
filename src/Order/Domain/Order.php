<?php
declare(strict_types=1);
namespace App\Order\Domain;
use App\Order\Domain\Enum\{OrderStatus, OrderEventType};
use App\Order\Domain\Event\{OrderEvent, OrderPlaced, OrderConfirmed};
use App\Order\Domain\ValueObject\{CustomerName, OrderVersion};
final class Order {
 public private(set) OrderStatus $state = OrderStatus::New;
 public private(set) ?CustomerName $customer = null;
 public private(set) OrderVersion $version;
 public bool $isConfirmed { get => $this->state === OrderStatus::Confirmed; }
 /** @var list<OrderEvent> */
 private array $pending = [];
 public function __construct(public readonly OrderId $id) { $this->version = new OrderVersion(); }
 public static function reconstitute(OrderId $id, array $events): self {
  $order = new self($id);
  foreach ($events as $event) {
   $order->apply(match(OrderEventType::from($event['type'])) {
    OrderEventType::Placed => new OrderPlaced(new CustomerName($event['payload']['customer'])),
    OrderEventType::Confirmed => new OrderConfirmed(),
   });
  }
  return $order;
 }
 public function place(string|CustomerName $customer): void {
  if ($this->state !== OrderStatus::New) throw new \DomainException('Order already exists');
  $this->record(new OrderPlaced(is_string($customer) ? new CustomerName($customer) : $customer));
 }
 public function confirm(): void {
  if (!$this->state->canConfirm()) throw new \DomainException('Only placed orders can be confirmed');
  $this->record(new OrderConfirmed());
 }
 private function record(OrderEvent $event): void { $this->apply($event); $this->pending[] = $event; }
 private function apply(OrderEvent $event): void {
  if ($event instanceof OrderPlaced && $this->state === OrderStatus::New) { $this->customer = $event->customer; $this->state = OrderStatus::Placed; }
  elseif ($event instanceof OrderConfirmed && $this->state->canConfirm()) { $this->state = OrderStatus::Confirmed; }
  else throw new \UnexpectedValueException('Invalid event history');
  $this->version = $this->version->next();
 }
 /** @return list<OrderEvent> */
 public function domainEvents(): array { return $this->pending; }
 public function pending(): array { return array_map(static fn(OrderEvent $e)=>['type'=>$e->type->value,'payload'=>$e->payload()],$this->pending); }
 public function expectedVersion(): int { return $this->version->value - count($this->pending); }
 public function status(): string { return $this->state->value; }
 public function markCommitted(): void { $this->pending = []; }
}
