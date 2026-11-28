<?php
// الكابستون - request بسيط بيمثل الطلب اللي جاي

namespace MiniFramework;

class Request
{
    public array $log = [];

    public function __construct(
        public string $method,
        public string $path,
        public array $headers = [],
    ) {}

    public function bearerToken(): ?string
    {
        $auth = $this->headers['Authorization'] ?? '';
        return str_starts_with($auth, 'Bearer ') ? substr($auth, 7) : null;
    }
}
