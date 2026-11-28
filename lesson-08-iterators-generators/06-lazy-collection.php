<?php
// الدرس 8 - الملف 6: إزاي LazyCollection بتشتغل (نسخة مبسطة)

class LazyCollection
{
    private $source;

    public function __construct(callable $source)
    {
        $this->source = $source;
    }

    public static function fromGenerator(callable $genFactory): static
    {
        return new static($genFactory);
    }

    // where و map بتبني plan بس - مفيش حساب هنا
    public function where(callable $fn): static
    {
        return new static(function () use ($fn) {
            foreach (($this->source)() as $item) {
                if ($fn($item)) {
                    yield $item;
                }
            }
        });
    }

    public function map(callable $fn): static
    {
        return new static(function () use ($fn) {
            foreach (($this->source)() as $item) {
                yield $fn($item);
            }
        });
    }

    // الحساب بيحصل لما تطلب قيمة فعلاً
    public function first(): mixed
    {
        foreach (($this->source)() as $item) {
            return $item; // يقف عند أول صف يطابق
        }
        return null;
    }

    public function each(callable $fn): void
    {
        foreach (($this->source)() as $item) {
            $fn($item);
        }
    }
}

// محاكاة مليون صف في الداتابيز
$users = fn () => (function () {
    for ($i = 1; $i <= 1000; $i++) {
        yield ['id' => $i, 'active' => $i % 2 === 0, 'name' => "مستخدم {$i}"];
    }
})();

$lazy = LazyCollection::fromGenerator($users)
    ->where(fn ($u) => $u['active'])   // plan بس
    ->map(fn ($u) => $u['name']);      // plan بس

// لحد هنا: صفر حسابات. أول صف يطابق بس اللي بيتجاب
echo $lazy->first(), PHP_EOL;

// في Laravel: User::cursor() و chunk() و LazyCollection نفس الفكرة
// chunk للعمليات اللي محتاجة دفعات زي insert جماعي
