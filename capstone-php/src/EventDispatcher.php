<?php
// الكابستون - الجزء 2: الـ Event Dispatcher (Observer - درس 12)
// الـ listeners closures (درس 4)

namespace MiniFramework;

class EventDispatcher
{
    private array $listeners = [];

    public function listen(string $event, callable $listener): void
    {
        $this->listeners[$event][] = $listener;
    }

    public function dispatch(string $event, array $payload = []): void
    {
        foreach ($this->listeners[$event] ?? [] as $listener) {
            $listener($payload);
        }
    }
}
