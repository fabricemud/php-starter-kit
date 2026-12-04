<?php
namespace Framework;

use AltoRouter;
use Psr\Http\Message\RequestInterface;

class Router
{
    protected AltoRouter $router;

    public function __construct()
    {
        $this->router = new AltoRouter();
    }

    public function map(string $method, string $uri, array|string|callable $action, ?string $name = null): self
    {
        $this->router->map($method, $uri, $action, $name);
        return $this;
    }

    public function get(string $uri, array|string|callable $action, ?string $name = null): self
    {
        return $this->map('GET', $uri, $action, $name);
    }

    public function post(string $uri, array|string|callable $action, ?string $name = null): self
    {
        return $this->map('POST', $uri, $action, $name);
    }

    public function put(string $uri, array|string|callable $action, ?string $name = null): self
    {
        return $this->map('PUT', $uri, $action, $name);
    }

    public function delete(string $uri, array|string|callable $action, ?string $name = null): self
    {
        return $this->map('DELETE', $uri, $action, $name);
    }

    public function patch(string $uri, array|string|callable $action, ?string $name = null): self
    {
        return $this->map('PATH', $uri, $action, $name);
    }

    public function match(RequestInterface $request)
    {
        
    }
}