<?php

namespace App\App\Console\Commands;

use App\App\Console\Command;
use App\Application;

final class MakeModelCommand extends Command
{
    public function __construct(protected readonly Application $app) {}

    public function name(): string
    {
        return 'make:model';
    }

    public function description(): string
    {
        return 'Crée un modèle : make:model Post';
    }

    public function handle(array $args, array $options): int
    {
        $name = $args[0] ?? null;
        if (!$name || !preg_match('/^[A-Z][A-Za-z0-9]*$/', $name)) {
            $this->error('Nom invalide (ex : Post).');
            return 1;
        }

        $stub = <<<'PHP'
            <?php

            namespace App\Models;

            use App\App\Model;

            final class {{name}} extends Model
            {
                // protected $table = "{{table_name}}";
            }

            PHP;
        $path = $this->app->appPath("Models/$name.php");
        $replace = str_replace('{{name}}', $name, $stub);
        $replace = str_replace('{{table_name}}', strtolower($name), $replace);
        return $this->writeFile($path, $replace) ? 0 : 1;
    }
}
