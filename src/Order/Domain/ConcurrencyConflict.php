<?php
declare(strict_types=1);
namespace App\Order\Domain;
final class ConcurrencyConflict extends \RuntimeException {}
