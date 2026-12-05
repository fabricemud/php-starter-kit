<?php

namespace App\App\Console;

abstract class Command
{
    abstract public function name(): string;

    abstract public function description(): string;

    /** @return int code de sortie (0 = succès) */
    abstract public function handle(array $args, array $options): int;

    protected function line(string $text = ''): void
    {
        fwrite(STDOUT, $text . PHP_EOL);
    }

    protected function info(string $text): void
    {
        $this->line("\033[32m$text\033[0m");
    }

    protected function comment(string $text): void
    {
        $this->line("\033[33m$text\033[0m");
    }

    protected function error(string $text): void
    {
        fwrite(STDERR, "\033[31m$text\033[0m" . PHP_EOL);
    }

    /** Écrit un fichier depuis un stub, sans écraser l'existant. */
    protected function writeFile(string $path, string $content): bool
    {
        if (is_file($path)) {
            $this->error("Le fichier existe déjà : $path");
            return false;
        }
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0o775, true);
        }
        file_put_contents($path, $content);
        $this->info('Créé : ' . str_replace(base_path() . '/', '', $path));

        return true;
    }
}
