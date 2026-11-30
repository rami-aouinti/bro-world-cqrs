<?php
declare(strict_types=1);
namespace App\Tests\Unit;
use App\Order\Domain\{Order, OrderId};
use App\Order\Domain\Enum\OrderStatus;
use App\Order\Domain\Event\OrderPlaced;
use App\Order\Domain\ValueObject\CustomerName;
use PHPUnit\Framework\TestCase;
final class ModernOrderTest extends TestCase {
 public function testTypedState(): void {
  $order = new Order(new OrderId('12345678-1234-1234-1234-123456789abc'));
  $order->place(new CustomerName(' Alice '));
  self::assertInstanceOf(OrderPlaced::class,$order->domainEvents()[0]);
  self::assertSame(OrderStatus::Placed,$order->state);
  self::assertSame('Alice',$order->customer->value);
  $order->confirm(); self::assertTrue($order->isConfirmed);
  $order->markCommitted(); self::assertSame(2,$order->expectedVersion()); self::assertSame([],$order->pending());
 }
 public function testValueEquality(): void { self::assertTrue((new CustomerName(' Alice '))->equals(new CustomerName('Alice'))); }
}
