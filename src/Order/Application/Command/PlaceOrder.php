<?php
declare(strict_types=1);
namespace App\Order\Application\Command;
final readonly class PlaceOrder { public function __construct(public string $id, public string $customer) {} }
