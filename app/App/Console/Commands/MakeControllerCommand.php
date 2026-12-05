<?php

namespace App\App\Console\Commands;

use App\App\Console\Command;
use App\Application;

final class MakeControllerCommand extends Command
{
    public function __construct(protected readonly Application $app) {}
    public function name(): string
    {
        return 'make:controller';
    }

    public function description(): string
    {
        return 'Crée un contrôleur : make:controller Post';
    }

    public function handle(array $args, array $options): int
    {
        $name = $args[0] ?? null;
        if (!$name || !preg_match('/^[A-Z][A-Za-z0-9]*$/', $name)) {
            $this->error('Nom invalide (ex : PostController).');
            return 1;
        }
        $name = str_ends_with($name, 'Controller') ? $name : $name . 'Controller';

        $stub = <<<'PHP'
            <?php

            namespace App\Controllers;

            use App\App\BaseController;
            use App\App\Response;

            final class {{name}} extends BaseController
            {
                public function index(): Response
                {
                    return view('home', ['title' => '{{name}}']);
                }
            }

            PHP;

        return $this->writeFile($this->app->appPath("Controllers/$name.php"), str_replace('{{name}}', $name, $stub)) ? 0 : 1;
    }
}
