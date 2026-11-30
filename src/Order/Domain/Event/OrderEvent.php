<?php
declare(strict_types=1);
namespace App\Order\Domain\Event;
use App\Order\Domain\Enum\OrderEventType;
interface OrderEvent { public OrderEventType $type { get; } public function payload(): array; }
