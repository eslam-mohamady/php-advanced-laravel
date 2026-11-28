<?php
// الدرس 7 - الملف 2: catches كتير و union catch

class PaymentException extends Exception {}
class OrderException extends Exception {}
class NetworkException extends Exception {}

function risky(int $case): void
{
    match ($case) {
        1 => throw new PaymentException('الدفع فشل'),
        2 => throw new OrderException('الأوردر اتلغى'),
        default => throw new NetworkException('الشبكة فصلت'),
    };
}

foreach ([1, 2, 3] as $case) {
    try {
        risky($case);
    } catch (PaymentException | OrderException $e) {
        // نوعين في catch واحد بفاصل بايب
        echo 'غلطة business: ', $e->getMessage(), PHP_EOL;
    } catch (NetworkException $e) {
        echo 'غلطة تقنية: ', $e->getMessage(), PHP_EOL;
    } catch (Throwable $e) {
        // حط الأخص الأول والأعم الآخر
        // أول catch بيوافق النوع هو اللي بينفذ
        echo 'حاجة تانية خالص', PHP_EOL;
    }
}
