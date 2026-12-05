<?php

namespace App\App;

class Config
{
    public function __construct(private readonly array $items) {}

    public function get(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $block = array_shift($segments);

        $value = $this->items[$block] ?? [];

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }
}
