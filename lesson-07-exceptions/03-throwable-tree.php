<?php
// الدرس 7 - الملف 3: شجرة Throwable - Exception مقابل Error

// كل القابل للرمي بينفذ Throwable
// Exception: غلطات متوقعة المفروض تمسكها
// Error: مشاكل المحرك نفسه (TypeError, DivisionByZeroError...)

try {
    $x = intdiv(10, 0); // Error مش Exception
} catch (DivisionByZeroError $e) {
    echo 'Error من المحرك: ', $e->getMessage(), PHP_EOL;
}

try {
    throw new LogicException('غلطة منطقية', 0, new InvalidArgumentException('السبب الأصلي'));
} catch (Exception $e) {
    echo $e->getMessage(), PHP_EOL;
    // previous: الـ exception اللي كان السبب
    echo 'السبب: ', $e->getPrevious()->getMessage(), PHP_EOL;
}

// القاعدة: امسك Exception وأولاده وسيب Error
// لكن catch (Throwable $e) مفيدة على حدود التطبيق (queue worker مثلاً)
try {
    throw new Error('حاجة وحشة جداً');
} catch (Throwable $e) {
    echo 'Throwable مسكت كل حاجة: ', get_class($e), PHP_EOL;
}
