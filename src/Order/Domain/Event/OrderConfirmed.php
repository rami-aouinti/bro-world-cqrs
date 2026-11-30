<?php
declare(strict_types=1);
namespace App\Order\Domain\Event;
use App\Order\Domain\Enum\OrderEventType;
final readonly class OrderConfirmed implements OrderEvent {
 public OrderEventType $type { get => OrderEventType::Confirmed; }
 #[\Override] public function payload(): array { return []; }
}
