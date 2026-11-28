<?php
// الدرس 11 - الملف 1: OPcache - أول وأهم تعديل

// بي إتش بي لغة مفسرة: كل طلب بيترجم الملفات لـ opcodes
// OPcache extension بيخزن أول ترجمة في ذاكرة مشتركة
// والطلبات الجاية تتخطى الترجمة

if (function_exists('opcache_get_status')) {
    $status = opcache_get_status(false);
    if ($status === false) {
        echo 'OPcache موجود بس مش متفعّل في الـ CLI', PHP_EOL;
        echo 'فعّله من php.ini:', PHP_EOL;
        echo '  zend_extension=opcache', PHP_EOL;
        echo '  opcache.enable=1', PHP_EOL;
        echo '  opcache.enable_cli=1  (للتجربة من الـ CLI)', PHP_EOL;
    } else {
        echo 'OPcache شغال', PHP_EOL;
        echo 'الذاكرة المستخدمة: ', print_r($status['memory_usage']['used_memory'], true), PHP_EOL;
    }
} else {
    echo 'OPcache مش متنصب في البيئة دي', PHP_EOL;
}

// على السيرفر الحقيقي (php.ini):
// opcache.validate_timestamps=0   في الإنتاج للأداء الأقصى
// وبعد كل deploy: opcache_reset() أو reload للـ php-fpm
// الكود الجديد والموقع قديم = اللغز المشهور اللي ده حلّه
