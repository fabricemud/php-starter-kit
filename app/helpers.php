<?php

use App\App\Response;
use App\App\Router;
use App\App\Session;
use App\App\View;
use App\Application;
use Illuminate\Container\Container;

if (! function_exists('app')) {
    /**
     * @template TClass of object
     *
     * @param  string|class-string<TClass>|null  $abstract
     * @return ($abstract is class-string<TClass> ? TClass : ($abstract is null ? Application : mixed))
     */
    function app($abstract = null, array $parameters = [])
    {
        if (is_null($abstract)) {
            return Container::getInstance();
        }
        return Container::getInstance()->make($abstract, $parameters);
    }
}

if (! function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        return app()->basePath($path);
    }
}

if (! function_exists('app_path')) {
    function app_path(string $path = ''): string
    {
        return app()->appPath($path);
    }
}

if (! function_exists('database_path')) {
    function database_path(string $path = ''): string
    {
        return app()->databasePath($path);
    }
}

if (! function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        return app()->config($key, $default);
    }
}

if (! function_exists('escape')) {
    function escape(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (! function_exists('view')) {
    function view(string $name, array $data = [], int $status = 200): Response
    {
        return new Response($status, body: app(View::class)->render($name, $data));
    }
}

if (! function_exists('redirect')) {
    function redirect(string $to, int $status = 302): Response
    {
        return new Response()->redirect($to, $status);
    }
}

if (! function_exists('session')) {
    function session(): Session
    {
        return app(Session::class);
    }
}

if (! function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return session()->token();
    }
}

if (! function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . escape(csrf_token()) . '">';
    }
}

if (! function_exists('method_field')) {
    function method_field(string $method): string
    {
        return '<input type="hidden" name="_method" value="' . escape(strtoupper($method)) . '">';
    }
}

if (! function_exists('route')) {
    function route(string $name, array $params = []): string
    {
        return app(Router::class)->url($name, $params);
    }
}
