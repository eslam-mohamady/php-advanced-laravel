<?php
// الكابستون - الجزء 4: الـ Pipeline (Middleware - درس 12)
// مبنية بالكامل على closures (درس 4)

namespace MiniFramework;

class Pipeline
{
    public function __construct(private array $middlewares = []) {}

    public function through(array $middlewares): static
    {
        return new static(array_merge($this->middlewares, $middlewares));
    }

    public function run(mixed $passable, callable $destination): mixed
    {
        $pipeline = array_reduce(
            array_reverse($this->middlewares),
            fn ($next, $middleware) => fn ($passable) => $middleware($passable, $next),
            $destination
        );

        return $pipeline($passable);
    }
}
