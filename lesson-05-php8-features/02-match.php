<?php
// الدرس 5 - الملف 2: match - الأخ الأكبر للـ switch

// بترجع قيمة: عيّنها لمتغير على طول
// مقارنة strict مش زي الـ switch
// مفيش break ولا fall through

function statusLabel(int $status): string
{
    return match ($status) {
        1 => 'جديد',
        2, 3 => 'قيد التنفيذ',   // قيم كتير لنفس النتيجة
        4 => 'مكتمل',
        default => 'غير معروف',
    };
}

echo statusLabel(1), PHP_EOL;
echo statusLabel(3), PHP_EOL;
echo statusLabel(99), PHP_EOL;

// مفيش حالة ولا default؟ UnhandledMatchError
try {
    echo match ('x') { 1 => 'واحد' };
} catch (UnhandledMatchError $e) {
    echo 'UnhandledMatchError: مفيش حالة طابقت', PHP_EOL;
}

// مقارنة strict: '1' مش بتساوي 1 هنا
echo match (1) { 1 => 'int واحد', '1' => 'string واحد' }, PHP_EOL;
