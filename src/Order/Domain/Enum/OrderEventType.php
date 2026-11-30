<?php
declare(strict_types=1);
namespace App\Order\Domain\Enum;
enum OrderEventType: string { case Placed = 'order.placed.v1'; case Confirmed = 'order.confirmed.v1'; }
