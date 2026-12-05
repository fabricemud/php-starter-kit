<?php

namespace App;

use App\App\Config;
use App\App\HttpException;
use App\App\Request;
use App\App\Response;
use App\App\Router;
use App\App\Session;
use App\App\View;
use Faker\Container\ContainerInterface;
use Illuminate\Container\Container;
use Psr\Http\Message\ServerRequestInterface;
use Throwable;
use Whoops\Handler\PrettyPageHandler;
use Whoops\Run;

class Application extends Container
{
    private ?Router $router = null;

    public function __construct(public readonly string $basePath, public readonly string $baseUrl = '')
    {
        static::setInstance($this);

        $this->registerBindings();

        date_default_timezone_set((string) $this->config('app.timezone', 'UTC'));
    }

    public function config(string $key, mixed $default = null): mixed
    {
        return $this->make(Config::class)->get($key, $default);
    }

    private function registerBindings(): void
    {
        $c = static::getInstance();

        $c->instance(static::class, $c);
        $c->instance(Container::class, $c);
        $c->instance(ContainerInterface::class, $c);

        $c->singleton(Config::class, fn () => new Config(require $this->appPath('config.php')));

        $c->singleton(Session::class, fn (Container $c) => new Session($c->make(Config::class)->get('app.session', [])));

        $c->singleton(Router::class, fn (Application $c) => new Router($c));

    }

    public function router(): Router
    {
        if ($this->router === null) {
            $router = $this->make(Router::class);
            $router->globalMiddleware($this->config('middleware', []));
            require $this->appPath('routes.php');
            $this->router = $router;
        }

        return $this->router;
    }

    public function run(ServerRequestInterface|Request $request): void
    {
        $this->instance(Request::class, $request);

        $this->handle($request)?->send();
    }


    public function handle(ServerRequestInterface|Request $request)
    {
        try {
            $this->make(Session::class)->start();

            return $this->router()->dispatch($request);
        } catch (Throwable $e) {

            $debug = $this->config('app.debug', false);

            $this->log($e);

            if ($debug) {
                $this->whoops($e);
                exit;
            }

            if ($e instanceof HttpException) {
                return $this->errorResponse($e->status, $e->getMessage());
            }{
                return $this->errorResponse(500, 'Erreur interne du serveur', $e);
            }

        }
    }

    protected function whoops(Throwable $e)
    {
        $whoops = new Run();
        $whoops->pushHandler(new PrettyPageHandler());
        $whoops->register();
        $whoops = new Run();
        $whoops->allowQuit(false);
        $whoops->writeToOutput(false);
        $whoops->pushHandler(new PrettyPageHandler());
        $html = $whoops->handleException($e);
    }

    private function errorResponse(int $status, string $message, ?Throwable $e = null): Response
    {
        if ($e !== null && $this->config('app.debug', false)) {
            $html = '<h1>' . e($e::class) . '</h1><p>' . e($e->getMessage()) . '</p><p><code>'
                . e($e->getFile() . ':' . $e->getLine()) . '</code></p><pre>' . e($e->getTraceAsString()) . '</pre>';

            return new Response($status, body: $html);
        }

        $html = $this->make(View::class)->render('errors/error', [
            'status'  => $status,
            'message' => $message,
        ]);

        return new Response($status, body: $html);
    }

    private function log(Throwable $e): void
    {
        $line = sprintf("[%s] %s: %s in %s:%d\n", date('c'), $e::class, $e->getMessage(), $e->getFile(), $e->getLine());
        @file_put_contents($this->basePath('logs/app.log'), $line, FILE_APPEND);
    }

    public function basePath(string $path = ''): string
    {
        return $this->joinPaths($this->basePath, $path);
    }

    public function appPath(string $path = '')
    {
        return $this->joinPaths($this->basePath('app'), $path);
    }

    public function publicPath(string $path = ''): string
    {
        return $this->joinPaths($this->basePath('public'), $path);
    }

    public function viewPath(string $path = ''): string
    {
        return $this->joinPaths($this->appPath('Views'), $path);
    }

    public function databasePath(string $path = ''): string
    {
        return $this->joinPaths($this->appPath('database'), $path);
    }

    public function joinPaths(?string $basePath = null, string ...$paths): string
    {
        foreach ($paths as $index => $path) {
            if (empty($path) && $path !== '0') {
                unset($paths[$index]);
            } else {
                $paths[$index] = DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR);
            }
        }

        return $basePath . implode('', $paths);
    }
    public function setProviders(array $providers = [])
    {
        foreach ($providers as $callable):
            call_user_func($callable, $this);
        endforeach;

        return $this;
    }
}
