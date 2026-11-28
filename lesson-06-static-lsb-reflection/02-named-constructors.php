<?php
// الدرس 6 - الملف 2: الـ static الحقيقي المفيد - named constructors

class Money
{
    // private constructor: الإنشاء بيعدي من البوابات الرسمية بس
    private function __construct(
        private int $amountInPiasters,
    ) {}

    // كل بوابة اسمها بيوصف جاية منين
    public static function fromPounds(float $pounds): static
    {
        return new static((int) round($pounds * 100));
    }

    public static function fromArray(array $data): static
    {
        return new static($data['piasters']);
    }

    public function format(): string
    {
        return number_format($this->amountInPiasters / 100, 2) . ' جنيه';
    }
}

echo Money::fromPounds(15.5)->format(), PHP_EOL;
echo Money::fromArray(['piasters' => 2500])->format(), PHP_EOL;

// new Money(100) ممنوع من برّا - التصميم بيحمي نفسه
