<?php
// الدرس 1 - الملف 6: const و final

class Response
{
    // const: ثابت مش بيتغيّر أبداً - توصله بـ ClassName::NAME
    public const HTTP_OK = 200;
    public const HTTP_NOT_FOUND = 404;
}

echo Response::HTTP_OK, PHP_EOL;

// final class: ممنوع حد يرث منه
final class Money
{
    public function __construct(public readonly int $amount) {}
}

// class FakeMoney extends Money {} // فكّ التعليق = Error

class PaymentService
{
    // final method: ممنوع overriding
    final public function charge(): string
    {
        return 'شحن أساسي';
    }
}

class StripePayment extends PaymentService
{
    // final public function charge(): string {} // فكّ التعليق = Error
    public function refund(): string
    {
        return 'استرجاع';
    }
}

echo (new StripePayment())->charge(), PHP_EOL;
echo (new StripePayment())->refund(), PHP_EOL;
