<?php
// الدرس 7 - الملف 5: report و render - الـ exception بيتصرف بنفسه (فكرة Laravel)

class PaymentFailedException extends Exception
{
    public function __construct(private string $gateway)
    {
        parent::__construct("بوابة {$gateway} رفضت العملية");
    }

    // report: بتتنده لما يتسجل في الـ log
    // مكان الإشعارات لفريق الدعم
    public function report(): void
    {
        echo '[LOG] غلطة دفع: ', $this->getMessage(), PHP_EOL;
        echo '[إشعار] اتبعت تنبيه لفريق الدعم', PHP_EOL;
    }

    // render: بترجع الرد اللي يطلع للمستخدم
    public function render(): array
    {
        return [
            'status' => 402,
            'body' => 'عذراً، عملية الدفع مكملتش. جرّب كارت تاني.',
        ];
    }
}

// محاكاة الـ exception handler بتاع Laravel
function handleRequest(callable $handler): void
{
    try {
        $handler();
        echo '200 OK', PHP_EOL;
    } catch (PaymentFailedException $e) {
        $e->report();              // سجّل وبلّغ
        $response = $e->render();  // وجّه الرد
        echo "HTTP {$response['status']}: {$response['body']}", PHP_EOL;
    }
}

// كل exception شايل سياسته بنفسه - والـ handler مرة واحدة بس
handleRequest(fn () => throw new PaymentFailedException('stripe'));
