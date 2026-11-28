<?php
// نفس الـ contract بتاع نسخة الـ PHP الخالص - حرفياً

namespace App\Contracts;

interface PaymentGateway
{
    public function charge(float $amount): string;
}
