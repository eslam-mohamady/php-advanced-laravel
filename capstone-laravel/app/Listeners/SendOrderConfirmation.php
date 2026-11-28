<?php

namespace App\Listeners;

use App\Events\OrderPlaced;

class SendOrderConfirmation
{
    public function handle(OrderPlaced $event): void
    {
        logger()->info("أوردر جديد من {$event->user} بمبلغ {$event->amount}");
    }
}
