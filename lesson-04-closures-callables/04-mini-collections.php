<?php
// الدرس 4 - الملف 4: closures مع الـ collections (نسخة مبسطة من collect)

// map و filter و each و reduce بتاخد closure
// والـ closure بتقفل على متغيرات براها بـ use
class Collection
{
    public function __construct(private array $items) {}

    public static function make(array $items): static
    {
        return new static($items);
    }

    public function map(callable $fn): static
    {
        return new static(array_map($fn, $this->items));
    }

    public function filter(callable $fn): static
    {
        return new static(array_values(array_filter($this->items, $fn)));
    }

    public function each(callable $fn): static
    {
        foreach ($this->items as $item) {
            $fn($item);
        }
        return $this;
    }

    public function reduce(callable $fn, mixed $initial = null): mixed
    {
        return array_reduce($this->items, $fn, $initial);
    }

    public function all(): array
    {
        return $this->items;
    }
}

$min = 3;

$result = Collection::make([1, 2, 3, 4, 5])
    ->filter(fn ($n) => $n >= $min)     // closure قفلت على $min
    ->map(fn ($n) => $n * 10)
    ->reduce(fn ($sum, $n) => $sum + $n, 0);

echo "المجموع: {$result}", PHP_EOL; // 120

Collection::make(['أحمد', 'منى'])->each(function ($name) {
    echo "أهلاً {$name}", PHP_EOL;
});
