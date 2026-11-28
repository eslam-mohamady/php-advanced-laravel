<?php
// الدرس 2 - الملف 3: الـ interface - العقد الخالص

// أسماء methods من غير أي كود
interface PaymentGateway
{
    public function charge(float $amount): string;
    public function refund(string $transactionId): bool;
}

// implements: الكلاس مجبور يكتبها كلها
class StripeGateway implements PaymentGateway
{
    public function charge(float $amount): string
    {
        return "stripe_tx_" . rand(1000, 9999) . " بمبلغ {$amount}";
    }

    public function refund(string $transactionId): bool
    {
        echo "Stripe بيرجّع {$transactionId}", PHP_EOL;
        return true;
    }
}

class PayPalGateway implements PaymentGateway
{
    public function charge(float $amount): string
    {
        return "paypal_tx_" . rand(1000, 9999) . " بمبلغ {$amount}";
    }

    public function refund(string $transactionId): bool
    {
        echo "PayPal بيرجّع {$transactionId}", PHP_EOL;
        return true;
    }
}

// الفرق عن abstract:
// abstract: كود جاهز بس وراثة واحدة
// interface: بلا كود، بس تقدر implements لكتير في نفس الكلاس

$gateways = [new StripeGateway(), new PayPalGateway()];
foreach ($gateways as $gateway) {
    echo $gateway->charge(250), PHP_EOL;
}
