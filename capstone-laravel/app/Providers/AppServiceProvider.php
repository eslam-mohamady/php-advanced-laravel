<?php

namespace App\Providers;

use App\Contracts\PaymentGateway;
use App\Services\FakeStripeGateway;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // نفس سطر bind بتاع نسختنا:
        // حد يطلب PaymentGateway؟ ابني FakeStripeGateway
        $this->app->bind(PaymentGateway::class, FakeStripeGateway::class);
    }
}
