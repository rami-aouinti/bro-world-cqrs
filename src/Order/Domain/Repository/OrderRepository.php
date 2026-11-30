<?php
declare(strict_types=1);
namespace App\Order\Domain\Repository;
use App\Order\Domain\{Order, OrderId};
interface OrderRepository { public function find(OrderId $id): ?Order; public function save(Order $order): void; }
