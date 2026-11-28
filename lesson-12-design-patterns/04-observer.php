<?php
// الدرس 12 - الملف 4: Observer Pattern - events و listeners

class EventDispatcher
{
    private array $listeners = [];

    // الكلاس بيسجل اهتمامه ويستنى النداء
    public function listen(string $event, callable $listener): void
    {
        $this->listeners[$event][] = $listener;
    }

    public function dispatch(string $event, array $payload = []): void
    {
        foreach ($this->listeners[$event] ?? [] as $listener) {
            $listener($payload);
        }
    }
}

$events = new EventDispatcher();

// مستمعين كتير لنفس الحدث
$events->listen('order.paid', function ($payload) {
    echo "إرسال إيميل تأكيد للأوردر {$payload['id']}", PHP_EOL;
});
$events->listen('order.paid', function ($payload) {
    echo "خصم المخزون للأوردر {$payload['id']}", PHP_EOL;
});

$events->dispatch('order.paid', ['id' => 42]);

// المستوى التاني في Laravel: model observers
// created و updated بتتنادى أوتوماتيك
// متزودهاش: الشغل بيحصل في الخفاء وصعب يتتبع
