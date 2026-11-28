<?php
// الدرس 2 - الملف 5: instanceof

class AppException extends Exception {}
class ValidationException extends AppException {}
class PaymentException extends AppException {}

$errors = [
    new ValidationException('الإيميل مش صح'),
    new PaymentException('الكارت اترفض'),
    new Exception('غلطة عامة'),
];

foreach ($errors as $e) {
    // instanceof بيسأل: الـ object ده نوعه إيه؟
    // شغال مع الوراثة: الابن instanceof الأب
    // وشغال مع الـ interfaces كمان
    if ($e instanceof ValidationException) {
        echo "غلطة تحقق: ", $e->getMessage(), PHP_EOL;
    } elseif ($e instanceof AppException) {
        echo "غلطة تطبيق: ", $e->getMessage(), PHP_EOL;
    } else {
        echo "غلطة مش معروفة: ", $e->getMessage(), PHP_EOL;
    }
}
