<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Events\OrderPlaced;

class OrderService
{
    // الـ Container بيحل الاتنين لوحده بالـ Reflection
    public function __construct(
        private PaymentGateway $gateway,
    ) {}

    public function place(string $user, float $amount): string
    {
        $result = $this->gateway->charge($amount);

        // نفس dispatch بتاعة نسختنا، بس جاهزة
        OrderPlaced::dispatch($user, $amount);

        return $result;
    }
}
