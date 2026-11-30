<?php
declare(strict_types=1);
namespace App\Shared\Infrastructure;
use Doctrine\DBAL\{Connection, DriverManager};
use Doctrine\DBAL\Tools\DsnParser;
final class ConnectionFactory {
 public function create(string $url): Connection {
  return DriverManager::getConnection((new DsnParser(['postgresql'=>'pdo_pgsql']))->parse($url));
 }
}
