<?php
declare(strict_types=1);
namespace App\Order\Domain;
final readonly class OrderId {
 public function __construct(public string $value) {
  if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/iD', $value)) {
   throw new \InvalidArgumentException('Invalid UUID');
  }
 }
}
