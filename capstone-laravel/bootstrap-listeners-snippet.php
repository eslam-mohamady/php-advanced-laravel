<?php
// تسجيل الـ listener - في bootstrap/app.php أو EventServiceProvider حسب الإصدار
// Laravel بيكتشف الـ listeners تلقائياً بالـ event discovery في الإصدارات الحديثة
// أو صراحة:
use App\Events\OrderPlaced;
use App\Listeners\SendOrderConfirmation;
use Illuminate\Support\Facades\Event;

Event::listen(OrderPlaced::class, SendOrderConfirmation::class);
