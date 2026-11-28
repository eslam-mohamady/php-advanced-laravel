<?php
// الدرس 4 - الملف 1: الـ closure - function من غير اسم

// بتتخزن في متغير زي أي قيمة
$greet = function (string $name): string {
    return "أهلاً يا {$name}";
};

echo $greet('إسلام'), PHP_EOL;

// تتبعت كـ argument لفانكشن تانية
function applyTwice(callable $fn, int $x): int
{
    return $fn($fn($x));
}

echo applyTwice(fn ($n) => $n + 1, 5), PHP_EOL; // 7

// وحتى تترجع كـ return value
function multiplier(int $factor): Closure
{
    return function (int $n) use ($factor): int {
        return $n * $factor;
    };
}

$triple = multiplier(3);
echo $triple(5), PHP_EOL; // 15
