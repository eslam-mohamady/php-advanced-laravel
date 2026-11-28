<?php
// الدرس 8 - الملف 5: تركيب generators - yield from و pipelines

// yield from بتفوض لـ generator تاني
function numbers(): Generator
{
    yield 1;
    yield 2;
}

function letters(): Generator
{
    yield 'أ';
    yield 'ب';
}

function all(): Generator
{
    yield from numbers();
    yield from letters();
}

foreach (all() as $v) {
    echo $v, PHP_EOL;
}

// pipelines: مصدر بيقرا، فلتر، وتحويل - كل مرحلة lazy
function source(): Generator
{
    for ($i = 1; $i <= 20; $i++) {
        yield $i;
    }
}

function filterEven(Generator $gen): Generator
{
    foreach ($gen as $n) {
        if ($n % 2 === 0) {
            yield $n;
        }
    }
}

function square(Generator $gen): Generator
{
    foreach ($gen as $n) {
        yield $n * $n;
    }
}

$result = square(filterEven(source()));
foreach ($result as $n) {
    echo $n, ' ';
}
echo PHP_EOL;

// قواعد شغل: الـ generator بيتستهلك لفة واحدة
$gen = source();
foreach ($gen as $n) { break; }
foreach ($gen as $n) { echo $n, ' '; } // يكمل من مكانه
echo PHP_EOL;
