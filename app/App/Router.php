<?php

namespace App\App;

use App\Application;
use Closure;
use JsonSerializable;
use Psr\Http\Message\ServerRequestInterface;
use RuntimeException;

final class Router
{
    /** @var Route[] */
    private array $routes = [];
    private array $globalMiddleware = [];
    private array $groupStack = [];

    public function __construct(private readonly Application $container) {}

    public function globalMiddleware(array $middleware): void
    {
        $this->globalMiddleware = $middleware;
    }

    public function get(string $uri, mixed $handler): Route
    {
        return $this->add('GET', $uri, $handler);
    }
    public function post(string $uri, mixed $handler): Route
    {
        return $this->add('POST', $uri, $handler);
    }
    public function put(string $uri, mixed $handler): Route
    {
        return $this->add('PUT', $uri, $handler);
    }
    public function patch(string $uri, mixed $handler): Route
    {
        return $this->add('PATCH', $uri, $handler);
    }
    public function delete(string $uri, mixed $handler): Route
    {
        return $this->add('DELETE', $uri, $handler);
    }
    public function query(string $uri, mixed $handler): Route
    {
        return $this->add('QUERY', $uri, $handler);
    }

    /** group(['prefix' => '/admin', 'middleware' => [Auth::class]], fn (Router $r) => ...) */
    public function group(array $options, Closure $routes): void
    {
        $this->groupStack[] = $options;
        $routes($this);
        array_pop($this->groupStack);
    }

    private function add(string $method, string $uri, mixed $handler): Route
    {
        $prefix = '';
        $middleware = [];
        foreach ($this->groupStack as $group) {
            $prefix .= '/' . trim($group['prefix'] ?? '', '/');
            array_push($middleware, ...($group['middleware'] ?? []));
        }

        $route = new Route($method, '/' . trim($prefix . '/' . trim($uri, '/'), '/'), $handler);
        $route->middleware(...$middleware);

        return $this->routes[] = $route;
    }

    /** @return Route[] */
    public function routes(): array
    {
        return $this->routes;
    }

    public function url(string $name, array $params = []): string
    {
        foreach ($this->routes as $route) {
            if ($route->name === $name) {
                return preg_replace_callback(
                    '/\{(\w+)(?::[^}]+)?\}/',
                    fn (array $m) => rawurlencode((string) ($params[$m[1]] ?? '')),
                    $route->uri,
                );
            }
        }

        throw new RuntimeException("Route [$name] introuvable.");
    }

    public function dispatch(Request|ServerRequestInterface $request): Response
    {
        $methodMismatch = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route->regex, $request->getUri()->getPath(), $matches)) {
                continue;
            }
            if ($route->method !== $request->getMethod()) {
                $methodMismatch = true;
                continue;
            }

            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

            return $this->run($route, $request, $params);
        }

        throw $methodMismatch
            ? new HttpException(405, 'Méthode non autorisée')
            : new HttpException(404, 'Page introuvable');
    }

    private function run(Route $route, Request|ServerRequestInterface $request, array $params): Response
    {
        $controller = $this->container->make($route->handler[0]);
        $call = [$controller, $route->handler[1]];
        $core = fn (Request|ServerRequestInterface $request): Response => $this->toResponse(
            $this->container->call($call, $params),
        );

        $middleware = array_reverse([...$this->globalMiddleware, ...$route->middleware]);

        $pipeline = array_reduce(
            $middleware,
            fn (Closure $next, string $class) => fn (Request|ServerRequestInterface $request) => $this->container->make($class)->handle($request, $next),
            $core,
        );

        return $pipeline($request);
    }

    private function toResponse(mixed $result): Response
    {
        return match (true) {
            $result instanceof Response => $result,
            is_array($result), $result instanceof JsonSerializable => new Response(body: $result)->withHeader("Content-Type", "application/json; charset=utf-8"),
            default                                             => new Response(body: (string) $result),
        };
    }
}
