<?php
// الدرس 9 - الملف 6: FilterIterator و LimitIterator

// FilterIterator: شرط من method اسمها accept
class EvenFilter extends FilterIterator
{
    public function accept(): bool
    {
        return $this->current() % 2 === 0;
    }
}

$numbers = new ArrayIterator(range(1, 20));
$evens = new EvenFilter($numbers);

foreach ($evens as $n) {
    echo $n, ' ';
}
echo PHP_EOL;

// LimitIterator: زي limit و offset في SQL
$limited = new LimitIterator(new ArrayIterator(range(1, 100)), 5, 10);
foreach ($limited as $n) {
    echo $n, ' ';
}
echo PHP_EOL;

// InfiniteIterator بيعيد اللفة للأبد
$infinite = new InfiniteIterator(new ArrayIterator(['أحمر', 'أخضر', 'أصفر']));
$limitedInfinite = new LimitIterator($infinite, 0, 7);
foreach ($limitedInfinite as $color) {
    echo $color, ' ';
}
echo PHP_EOL;

// كل واحد decorator على اللي قبله
