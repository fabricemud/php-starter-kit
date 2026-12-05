<?php

namespace App\App;

class Session
{
    private bool $started = false;

    public function __construct(private readonly array $config = []) {}

    public function start(): void
    {
        if ($this->started) {
            return;
        }
        $this->started = true;

        if (PHP_SAPI === 'cli') {
            $_SESSION ??= [];
            return;
        }

        session_name($this->config['name'] ?? 'nm_session_fabmud');
        session_set_cookie_params([
            'lifetime' => (int) ($this->config['lifetime'] ?? 7200),
            'path'     => '/',
            'secure'   => (bool) ($this->config['secure'] ?? false),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();

        // Rotation des messages flash : "new" devient "old" à la requête suivante
        $_SESSION['_flash']['old'] = $_SESSION['_flash']['new'] ?? [];
        $_SESSION['_flash']['new'] = [];
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function flash(string $key, mixed $value): void
    {
        $_SESSION['_flash']['new'][$key] = $value;
    }

    public function getFlash(string $key, mixed $default = null): mixed
    {
        return $_SESSION['_flash']['new'][$key] ?? $_SESSION['_flash']['old'][$key] ?? $default;
    }

    public function token(): string
    {
        return $_SESSION['_token'] ??= bin2hex(random_bytes(32));
    }

    public function regenerate(): void
    {
        if (PHP_SAPI !== 'cli') {
            session_regenerate_id(true);
        }
    }

    public function destroy(): void
    {
        $_SESSION = [];
        if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}
