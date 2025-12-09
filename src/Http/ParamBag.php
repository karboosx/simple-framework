<?php

namespace SimpleFramework\Http;

class ParamBag
{
    public function __construct(
        private array $params = []
    ) {}

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->params[$key] ?? $default;
    }

    public function set(string $key, mixed $value): void
    {
        $this->params[$key] = $value;
    }

    public function all(): array
    {
        return $this->params;
    }
}

