<?php
// الدرس 4 - الملف 5: دوال بتاخد closures - when و tap و rescue (نسخة مبسطة)

class Query
{
    private array $wheres = [];

    // when: شرط + closure = query ديناميكي
    public function when(mixed $value, callable $fn): static
    {
        if ($value) {
            $fn($this);
        }
        return $this;
    }

    public function where(string $col, mixed $val): static
    {
        $this->wheres[$col] = $val;
        return $this;
    }

    public function dump(): void
    {
        print_r($this->wheres);
    }
}

// لو $active فاضي، الـ closure مش بتتنفذ خالص
$active = true;
(new Query())->when($active, fn ($q) => $q->where('active', 1))->dump();

$active = null;
(new Query())->when($active, fn ($q) => $q->where('active', 1))->dump();

// tap: تنفذ closure وترجع القيمة زي ما هي
function tap(mixed $value, callable $fn): mixed
{
    $fn($value);
    return $value;
}

$user = tap(['name' => 'إسلام'], function (&$u) {
    echo 'تنفيذ جانبي على اليوزر', PHP_EOL;
});

// rescue: حصل exception؟ ارجع قيمة افتراضية بدل ما التطبيق يقع
function rescue(callable $fn, mixed $fallback = null): mixed
{
    try {
        return $fn();
    } catch (Throwable $e) {
        echo '(rescue مسكت: ', $e->getMessage(), ')', PHP_EOL;
        return $fallback;
    }
}

$value = rescue(fn () => throw new RuntimeException('السيرفر مش راد'), 'القيمة الاحتياطية');
echo $value, PHP_EOL;
