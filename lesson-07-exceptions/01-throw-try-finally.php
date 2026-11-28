<?php
// الدرس 7 - الملف 1: throw و try/catch و finally

function withdraw(float $balance, float $amount): float
{
    // throw بتقطع التنفيذ فوراً
    if ($amount > $balance) {
        throw new RuntimeException('الرصيد مش كفاية');
    }
    return $balance - $amount;
}

// الكود الخطير جوا try والتعامل في catch
try {
    $new = withdraw(100, 250);
    echo 'الرصيد الجديد: ', $new, PHP_EOL; // مش هيوصل هنا
} catch (RuntimeException $e) {
    // الرمية لفت لحد ما لقت حد يمسكها
    echo 'اتمسكت: ', $e->getMessage(), PHP_EOL;
} finally {
    // finally بتتنفذ دايماً - حتى مع return جوا الـ try
    echo 'finally: قفل الاتصال / تنضيف دايماً', PHP_EOL;
}

// مفيش catch مناسب؟ التطبيق يقع بـ Uncaught Exception
