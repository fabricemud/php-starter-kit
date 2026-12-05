<?php

namespace App\App\Console\Commands;

use App\App\Capsule;
use App\App\Console\Command;
use App\Application;
use App\App\Migration;
use Illuminate\Database\Schema\Blueprint;
use PDO;

final class MigrateCommand extends Command
{
    public function __construct(protected readonly Application $app) {}

    public function name(): string
    {
        return 'migrate';
    }

    public function description(): string
    {
        return 'Exécute les migrations en attente';
    }

    public function handle(array $args, array $options): int
    {
        $tableName = $this->app->config('app.migration', 'migrations');

        if (!Capsule::schema()->hasTable($tableName)) {
            $this->createMigrationTable($tableName);
        }
        $db = Capsule::connection()->getPdo();

        $selectQuery = $db->prepare("SELECT migration FROM {$db->quote($tableName)}");
        $selectQuery->execute();
        $ran = array_column($selectQuery->fetchAll(PDO::FETCH_ASSOC), 'migration');
        $files = glob($this->app->databasePath('migrations/*.php')) ?: [];
        sort($files);

        $pending = array_filter($files, fn ($f) => !in_array(basename($f, '.php'), $ran, true));

        if (!$pending) {
            $this->comment('Rien à migrer.');
            return 0;
        }

        $batchQuery = $db->prepare("SELECT COALESCE(MAX(batch), 0) FROM {$db->quote($tableName)}");
        $batchQuery->execute();
        $batch = (int) $batchQuery->fetchColumn() + 1;

        foreach ($pending as $file) {
            $name = basename($file, '.php');
            /** @var Migration $migration */
            $migration = require $file;
            $migration->up();
            $migrate =  $db->prepare("INSERT INTO {$db->quote($tableName)} (migration, batch) VALUES (:mig, :bat)");
            $migrate->execute(['mig' => $name, 'bat' => $batch]);

            $this->info("Migré : $name");
        }

        return 0;
    }

    protected function createMigrationTable(string $table)
    {
        Capsule::schema()->create($table, function (Blueprint $table) {
            $table->id();
            $table->string('migration')->nullable(false)->unique();
            $table->integer('batch')->nullable(false);
        });
    }
}
