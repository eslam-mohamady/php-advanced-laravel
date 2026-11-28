<?php
// الدرس 2 - الملف 4: الـ polymorphism و Type Hinting بالـ interface

interface Notifier
{
    public function send(string $to, string $message): void;
}

class MailNotifier implements Notifier
{
    public function send(string $to, string $message): void
    {
        echo "إيميل لـ {$to}: {$message}", PHP_EOL;
    }
}

class SmsNotifier implements Notifier
{
    public function send(string $to, string $message): void
    {
        echo "رسالة SMS لـ {$to}: {$message}", PHP_EOL;
    }
}

// Type Hinting بالـ interface: هات أي حاجة implements الـ interface
// PHP نفسه بيضمن العقد - غلط؟ TypeError واضح على طول
function notifyUser(Notifier $notifier, string $to): void
{
    // الكود ينادي send ومش يهمه مين بيبعت
    $notifier->send($to, 'أوردرك اتأكد');
}

notifyUser(new MailNotifier(), 'eslam@example.com');
notifyUser(new SmsNotifier(), '01093718285');

// notifyUser(new stdClass(), 'x'); // فكّ التعليق = TypeError

// افصل المطلوب عن طريقة التنفيذ = مرونة Laravel
// بدّل الـ mail driver من الكونفيج من غير ما كودك يتغيّر
