<?php
declare(strict_types=1);
namespace App\Order\Domain\ValueObject;
final readonly class OrderVersion {
 public function __construct(public int $value = 0) { if ($value < 0) throw new \InvalidArgumentException('Negative version'); }
 public function next(): self { return new self($this->value + 1); }
 public function equals(self $other): bool { return $this->value === $other->value; }
}
