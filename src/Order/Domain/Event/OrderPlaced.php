<?php
declare(strict_types=1);
namespace App\Order\Domain\Event;
use App\Order\Domain\Enum\OrderEventType;
use App\Order\Domain\ValueObject\CustomerName;
final readonly class OrderPlaced implements OrderEvent {
 public OrderEventType $type { get => OrderEventType::Placed; }
 public function __construct(public CustomerName $customer) {}
 #[\Override] public function payload(): array { return ['customer'=>$this->customer->value]; }
}
