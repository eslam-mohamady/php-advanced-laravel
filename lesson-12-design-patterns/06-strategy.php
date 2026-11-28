<?php
// الدرس 12 - الملف 6: Strategy Pattern

// نفس العملية بأكتر من طريقة تنفيذ - interface واحد وكل طريقة كلاس لوحده
interface CacheStore
{
    public function get(string $key): mixed;
    public function put(string $key, mixed $value): void;
}

class RedisStore implements CacheStore
{
    public function get(string $key): mixed { return "redis:{$key}"; }
    public function put(string $key, mixed $value): void { echo "تخزين في Redis: {$key}", PHP_EOL; }
}

class FileStore implements CacheStore
{
    public function get(string $key): mixed { return "file:{$key}"; }
    public function put(string $key, mixed $value): void { echo "تخزين في ملف: {$key}", PHP_EOL; }
}

class ArrayStore implements CacheStore
{
    private array $data = [];
    public function get(string $key): mixed { return $this->data[$key] ?? null; }
    public function put(string $key, mixed $value): void { $this->data[$key] = $value; }
}

// التبديل من الكونفيج من غير تغيير كود
class CacheManager
{
    public function __construct(private array $config) {}

    public function store(?string $name = null): CacheStore
    {
        $name ??= $this->config['default'];
        return match ($name) {
            'redis' => new RedisStore(),
            'file' => new FileStore(),
            'array' => new ArrayStore(),
        };
    }
}

// غيّر سطر في الكونفيج بس
$config = ['default' => $_ENV['CACHE_DRIVER'] ?? 'file'];
$cache = (new CacheManager($config))->store();
$cache->put('user_1', 'إسلام');

// في Laravel: الكاش Redis/file/array والكيو Redis/database/sync
