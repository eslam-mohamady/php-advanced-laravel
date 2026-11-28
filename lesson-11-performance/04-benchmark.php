<?php
// الدرس 11 - الملف 4: قس قبل وبعد - متظبطش بإحساسك

function bench(string $label, callable $fn, int $times = 100000): void
{
    $start = hrtime(true);
    for ($i = 0; $i < $times; $i++) {
        $fn();
    }
    $elapsed = (hrtime(true) - $start) / 1e6;
    echo "{$label}: {$elapsed} ms لـ {$times} مرة", PHP_EOL;
}

$data = range(1, 1000);

// مثال: array_merge في loop مقابل spread
bench('array_merge في loop', function () use ($data) {
    $result = [];
    foreach (array_chunk($data, 10) as $chunk) {
        $result = array_merge($result, $chunk);
    }
}, 1000);

bench('spread في loop', function () use ($data) {
    $result = [];
    foreach (array_chunk($data, 10) as $chunk) {
        array_push($result, ...$chunk);
    }
}, 1000);

// Octane كمان بيدي ميزات إضافية:
// - concurrent tasks: تلاتة APIs في وقت واحد
// - tick: شغل مجدول جوا السيرفر
// - tables: ذاكرة مشتركة بين الـ workers
