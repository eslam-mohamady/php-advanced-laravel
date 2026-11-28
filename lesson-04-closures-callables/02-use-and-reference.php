<?php
// الدرس 4 - الملف 2: كلمة use - تمرير متغيرات من برّا

// الـ closure مش شايفة اللي براها تلقائياً
// use بتدخل متغير من النطاق الخارجي
$prefix = 'يا هندسة';

$shout = function (string $name) use ($prefix): string {
    return "{$prefix} {$name}!";
};

echo $shout('إسلام'), PHP_EOL;

// use بتاخد نسخة وقت التعريف مش وقت التنفيذ
$prefix = 'أستاذ';
echo $shout('إسلام'), PHP_EOL; // لسه "يا هندسة"

// علامة & بتبعت المتغير بالـ reference - التغييرات بتحصل على الأصل
$total = 0;
$add = function (int $n) use (&$total): void {
    $total += $n;
};

$add(10);
$add(20);
echo $total, PHP_EOL; // 30
