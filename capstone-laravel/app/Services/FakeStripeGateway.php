<?php

namespace App\Services;

use App\Contracts\PaymentGateway;

class FakeStripeGateway implements PaymentGateway
{
    public function charge(float $amount): string
    {
        // config() بيقرا من config/services.php - dot notation زي الـ Config بتاعنا
        $key = config('services.stripe.key');

        return "شحن {$amount} جنيه عبر Stripe (مفتاح: {$key})";
    }
}
