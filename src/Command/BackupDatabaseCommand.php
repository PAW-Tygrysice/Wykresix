<?php

namespace App\Command;

use Doctrine\DBAL\Connection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;

#[AsCommand('app:database:backup', 'Copies the SQLite database to the backups/ directory')]
final class BackupDatabaseCommand
{
    public function __construct(
        private readonly Connection $connection,
        private readonly Filesystem $filesystem,
        #[Autowire('%kernel.project_dir%/backups')]
        private readonly string $backupDir,
        #[Autowire('%kernel.environment%')]
        private readonly string $environment,
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
        #[Option('Number of backups to keep')] int $keep = 14,
    ): int {
        if ($keep < 1) {
            $io->error('The --keep option must be at least 1.');

            return Command::INVALID;
        }

        $this->filesystem->mkdir($this->backupDir);
        $prefix = $this->backupDir.'/data_'.$this->environment.'_';
        $file = $prefix.date('Y-m-d_His').'.db';

        $this->connection->executeStatement('VACUUM INTO '.$this->connection->quote($file));

        $result = (new \PDO('sqlite:'.$file))->query('PRAGMA integrity_check')->fetchColumn();
        if ('ok' !== $result) {
            $io->error(sprintf('The backup %s is damaged: %s', $file, $result));

            return Command::FAILURE;
        }

        $backups = glob($prefix.'*.db');
        rsort($backups);
        $this->filesystem->remove(array_slice($backups, $keep));

        $io->success(sprintf('Backup saved: %s', $file));

        return Command::SUCCESS;
    }
}
