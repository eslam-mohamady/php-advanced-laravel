<?php
// الدرس 9 - الملف 4: ArrayIterator و ArrayObject

$data = ['name' => 'إسلام', 'age' => 26];

// بيلفوا array ويخلوها foreach ready بـ methods جاهزة
// بدل خمس methods بتكتبها بإيدك: delegate للـ array
$it = new ArrayIterator($data);
foreach ($it as $key => $value) {
    echo "{$key}: {$value}", PHP_EOL;
}
echo $it->count(), PHP_EOL;
$it->offsetSet('city', 'القاهرة');
echo $it->offsetGet('city'), PHP_EOL;

// ArrayObject بيضيف append و getIterator وبيشتغل كـ object
$obj = new ArrayObject(['أ', 'ب']);
$obj->append('ت');
foreach ($obj as $v) {
    echo $v, ' ';
}
echo PHP_EOL;
