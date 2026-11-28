<?php
// الدرس 11 - الملف 2: Preloading - ميزة PHP 7.4

// الفكرة: حمّل الكلاسات المهمة وقت الإقلاع
// جاهزة قبل ما أول طلب يوصل

// سكريبت الـ preload بتشاور عليه في php.ini:
//   opcache.preload=/path/to/preload.php
//   opcache.preload_user=www-data

// جواه بتعمل require أو opcache_compile_file للكلاسات المهمة:
$example = <<<'CODE'
<?php
// preload.php - شكل الملف على السيرفر
$files = glob('/var/www/app/src/*.php');
foreach ($files as $file) {
    opcache_compile_file($file); // ترجمة مرة واحدة وقت الإقلاع
}
CODE;

echo $example, PHP_EOL, PHP_EOL;
echo 'في Laravel في مولدات قايمة جاهزة بتطلّع أهم كلاسات vendor', PHP_EOL;

// الفايدة: كلاسات vendor محملة دايماً مش بتتترجم مع كل طلب
