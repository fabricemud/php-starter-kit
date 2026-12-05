<?php

namespace App\App\Console;

use App\App\Console\Commands\DBResetCommand;
use App\App\Console\Commands\MakeControllerCommand;
use App\App\Console\Commands\MakeMigrationCommand;
use App\App\Console\Commands\MakeModelCommand;
use App\App\Console\Commands\MigrateCommand;
use App\App\Console\Commands\MigrateRollbackCommand;
use App\Application;

final class Kernel
{
    private const array DEFAULT_COMMANDS = [
        MigrateCommand::class,
        DBResetCommand::class,
        MakeControllerCommand::class,
        MakeModelCommand::class,
        MakeMigrationCommand::class,
    ];

    /** @var array<string, Command> */
    private array $commands = [];

    public function __construct(private readonly Application $app)
    {
        $classes = [...self::DEFAULT_COMMANDS, ...$app->config('commands', [])];

        foreach ($classes as $class) {
            $this->register($app->make($class));
        }
    }

    public function register(Command $command): void
    {
        $this->commands[$command->name()] = $command;
    }

    public function handle(array $argv): int
    {
        array_shift($argv);
        $name = array_shift($argv) ?? 'list';
        [$args, $options] = $this->parse($argv);

        if ($name === 'list' || $name === 'help' || isset($options['help'])) {
            return $this->list();
        }

        if (!isset($this->commands[$name])) {
            fwrite(STDERR, "Commande inconnue : $name\n");
            $this->list();
            return 1;
        }

        return $this->commands[$name]->handle($args, $options);
    }

    private function parse(array $argv): array
    {
        $args = $options = [];

        foreach ($argv as $arg) {
            if (str_starts_with($arg, '--')) {
                [$key, $value] = array_pad(explode('=', substr($arg, 2), 2), 2, true);
                $options[$key] = $value;
            } else {
                $args[] = $arg;
            }
        }

        return [$args, $options];
    }

    private function list(): int
    {
        echo "Usage : php console <commande> [arguments] [--options]\n\nCommandes disponibles :\n";

        ksort($this->commands);
        foreach ($this->commands as $name => $command) {
            printf("  \033[32m%-20s\033[0m %s\n", $name, $command->description());
        }

        return 0;
    }
}
