<?php
declare(strict_types=1);
namespace App\Order\Domain\Enum;
enum OrderStatus: string { case New = 'new'; case Placed = 'placed'; case Confirmed = 'confirmed'; public function canConfirm(): bool { return $this === self::Placed; } }
