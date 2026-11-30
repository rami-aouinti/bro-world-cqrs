<?php
declare(strict_types=1);
namespace App\Order\Infrastructure\Console;
use App\Order\Infrastructure\Persistence\PostgresEventStore;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
#[AsCommand(name:'app:orders:replay')]
final class ReplayCommand extends Command {
 public function __construct(private PostgresEventStore $store) { parent::__construct(); }
 protected function execute(InputInterface $input, OutputInterface $output): int {
  $this->store->replay(); $output->writeln('Projection rebuilt'); return self::SUCCESS;
 }
}
