<?php

namespace App\App\Console\Commands;

use App\App\Capsule;
use App\App\Console\Command;
use App\Application;
use PDO;

final class DBResetCommand extends Command
{
    public function __construct(protected readonly Application $app) {}

    public function name(): string
    {
        return 'db:reset';
    }

    public function description(): string
    {
        return 'supprimer toutes les tables';
    }

    public function handle(array $args, array $options): int
    {
        Capsule::schema()->dropAllTables();
        $this->info("Table supprimer");
        return 0;
    }
}
