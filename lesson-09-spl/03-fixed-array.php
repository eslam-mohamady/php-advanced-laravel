<?php
// الدرس 9 - الملف 3: SplFixedArray - ذاكرة أقل وسرعة أعلى

// حجم ثابت ومفاتيح أرقام صحيحة بس
// الـ array العادية hash table مكلفة
$size = 100000;

$start = memory_get_usage();
$fixed = new SplFixedArray($size);
for ($i = 0; $i < $size; $i++) {
    $fixed[$i] = $i;
}
$fixedMem = memory_get_usage() - $start;

$start = memory_get_usage();
$normal = [];
for ($i = 0; $i < $size; $i++) {
    $normal[$i] = $i;
}
$normalMem = memory_get_usage() - $start;

echo "SplFixedArray: ", round($fixedMem / 1024 / 1024, 1), " ميجا", PHP_EOL;
echo "array عادية:   ", round($normalMem / 1024 / 1024, 1), " ميجا", PHP_EOL;

// للبيانات الرقمية الضخمة معروفة الحجم
// ممنوع مفاتيح نصية: $fixed['name'] = 1; // Error
