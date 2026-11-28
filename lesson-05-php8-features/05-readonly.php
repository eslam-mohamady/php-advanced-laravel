<?php
// الدرس 5 - الملف 5: readonly

// PHP 8.1: readonly properties - اتعيّنت مرة واحدة بس
// PHP 8.2: readonly classes - كل الـ properties readonly
readonly class Money
{
    public function __construct(
        public int $amount,
        public string $currency = 'EGP',
    ) {}
}

$price = new Money(1500);
echo "{$price->amount} {$price->currency}", PHP_EOL;

// $price->amount = 2000; // فكّ التعليق = Error: ممنوع تغيير readonly

// بتضمن immutability: أسهل تتبع وأأمن
// مثالية لـ Money و Email و الـ DTOs

class UserMailer
{
    // readonly property عادية في class مش readonly
    public function __construct(
        private readonly string $fromAddress = 'noreply@example.com',
    ) {}

    public function from(): string
    {
        return $this->fromAddress;
    }
}

echo (new UserMailer())->from(), PHP_EOL;
