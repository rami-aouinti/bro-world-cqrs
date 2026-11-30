<?php
declare(strict_types=1);
namespace App\Order\Application\Query;
use App\Order\Domain\OrderId;
use Doctrine\DBAL\Connection;
final class GetOrderHandler {
 public function __construct(private Connection $db) {}
 public function __invoke(GetOrder $query): ?array {
  return $this->db->fetchAssociative('SELECT * FROM order_read_model WHERE id = ?', [(new OrderId($query->id))->value]) ?: null;
 }
}
