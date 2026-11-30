<?php
declare(strict_types=1);
namespace App\Order\Domain\ValueObject;
final readonly class CustomerName implements \Stringable {
 public string $value;
 public function __construct(string $value) { $value = trim($value); if ($value === '' || strlen($value)>200) throw new \InvalidArgumentException('Invalid customer'); $this->value = $value; }
 public function equals(self $other): bool { return $this->value === $other->value; }
 public function __toString(): string { return $this->value; }
}
