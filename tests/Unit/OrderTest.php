<?php
declare(strict_types=1);
namespace App\Tests\Unit;
use App\Order\Domain\{Order, OrderId};
use PHPUnit\Framework\TestCase;
final class OrderTest extends TestCase {
 private function id(): OrderId { return new OrderId('12345678-1234-1234-1234-123456789abc'); }
 public function testReplay(): void {
  $order = new Order($this->id()); $order->place('Alice'); $order->confirm();
  self::assertCount(2,$order->pending());
  $restored = Order::reconstitute($this->id(),$order->pending());
  self::assertSame('confirmed',$restored->status());
  self::assertSame(2,$restored->expectedVersion());
  self::assertSame([],$restored->pending());
 }
 public function testCannotConfirmNewOrder(): void {
  $this->expectException(\DomainException::class);
  (new Order($this->id()))->confirm();
 }
 public function testInvalidCustomer(): void {
  $this->expectException(\InvalidArgumentException::class);
  (new Order($this->id()))->place(' ');
 }
}
