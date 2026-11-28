<?php
// الدرس 8 - الملف 3: الـ Generators - كلمة yield

// function عادية فيها yield
function countdown(int $start): Generator
{
    $i = $start;
    while ($i > 0) {
        // بتتنفذ لحد yield وتنام حافظة مكانها
        // وتصحى من مكانها لما تطلب اللي بعده
        yield $i;
        $i--;
    }
    echo 'انطلاق!', PHP_EOL;
}

foreach (countdown(3) as $n) {
    echo $n, PHP_EOL;
}

// ذاكرة ثابتة: عشرة أو مليون - نفس الحجم
echo 'ذاكرة قبل: ', memory_get_usage(), PHP_EOL;
$big = (function () {
    for ($i = 1; $i <= 1_000_000; $i++) {
        yield $i;
    }
})();
echo 'ذاكرة بعد مليون قيمة (generator): ', memory_get_usage(), PHP_EOL;
// قارن: range(1, 1000000) بتبني array كاملة في الذاكرة

// مفتاح وقيمة زي array بالظبط
function configLines(): Generator
{
    yield 'env' => 'production';
    yield 'debug' => 'false';
}

foreach (configLines() as $key => $value) {
    echo "{$key} = {$value}", PHP_EOL;
}

// return لقيمة أخيرة من الـ generator
function withReturn(): Generator
{
    yield 1;
    yield 2;
    return 'خلصت';
}

$gen = withReturn();
foreach ($gen as $v) { echo $v, PHP_EOL; }
echo $gen->getReturn(), PHP_EOL;
