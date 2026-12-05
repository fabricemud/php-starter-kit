<?php

namespace App\App\Console\Commands;

use App\App\Console\Command;
use App\Application;

final class MakeMigrationCommand extends Command
{
    public function __construct(protected readonly Application $app) {}
    public function name(): string
    {
        return 'make:migration';
    }

    public function description(): string
    {
        return 'Crée une migration : make:migration create_posts_table';
    }

    public function handle(array $args, array $options): int
    {
        $name = $args[0] ?? null;
        if (!$name || !preg_match('/^[a-z][a-z0-9_]*$/', $name)) {
            $this->error('Nom invalide (snake_case, ex : create_posts_table).');
            return 1;
        }

        $stub = <<<'PHP'
            <?php
            use Illuminate\Database\Schema\Blueprint;
            use App\App\Capsule;
            use App\App\Migration;

            return new class extends Migration{
                public function up(): void
                {
                    Capsule::schema()->create('', function (Blueprint $table) {
                        $table->id();
                        $table->timestamps();
                    });
                }

                public function down(): void
                {
                    // Capsule::schema()->dropIfExists();
                }
            };

            PHP;

        return $this->writeFile($this->app->databasePath('migrations/' . date('Y_m_d_His') . "_$name.php"), $stub) ? 0 : 1;
    }
}
