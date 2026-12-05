<?php

namespace App\App;

class Route
{
    public readonly string $regex;
    public private(set) array $middleware = [];
    public private(set) ?string $name = null;

    public function __construct(
        public readonly string $method,
        public readonly string $uri,
        public readonly mixed $handler,
    ) {
        // /notes/{id} ou /notes/{id:\d+}
        $this->regex = '#^' . preg_replace_callback(
            '/\{(\w+)(?::([^}]+))?\}/',
            fn (array $m) => '(?P<' . $m[1] . '>' . ($m[2] ?? '[^/]+') . ')',
            $uri,
        ) . '$#';
    }

    public function middleware(string ...$middleware): static
    {
        array_push($this->middleware, ...$middleware);

        return $this;
    }

    public function name(string $name): static
    {
        $this->name = $name;

        return $this;
    }
}
