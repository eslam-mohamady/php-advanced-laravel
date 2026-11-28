<?php
// الدرس 7 - الملف 6: rescue و abort (نسخة مبسطة)

// rescue: جرّب، ولو رمت ارجع قيمة احتياطية
function rescue(callable $fn, mixed $fallback = null): mixed
{
    try {
        return $fn();
    } catch (Throwable $e) {
        echo '(اتسجلت في الـ log: ', $e->getMessage(), ')', PHP_EOL;
        return $fallback;
    }
}

// الـ API الخارجي وقع؟ المستخدم يشوف صفحة كاملة مش شاشة بيضا
$rate = rescue(fn () => throw new RuntimeException('timeout'), 30.5);
echo 'سعر الصرف: ', $rate, PHP_EOL;

// abort: رد سريع بكود HTTP من أي مكان
class HttpException extends Exception {}

function abort(int $status): never
{
    throw new HttpException("HTTP {$status}", $status);
}

function showOrder(?array $order, bool $isOwner): array
{
    if ($order === null) {
        abort(404);
    }
    if (! $isOwner) {
        abort(403);
    }
    return $order;
}

try {
    showOrder(['id' => 1], false);
} catch (HttpException $e) {
    echo 'رد تلقائي: ', $e->getMessage(), PHP_EOL;
}

// أنماط شغل حقيقية:
// - متمسكش وانت مش عارف تتصرف (سيبها تطلع)
// - رسالة المستخدم غير رسالة الـ log
// - report للغلطات اللي تستاهل تنبيه فوري
