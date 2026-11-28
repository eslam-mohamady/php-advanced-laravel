<?php
// الدرس 2 - الملف 2: الـ abstract class

// أساس للوراثة بس: ممنوع تعمل منه object
// methods جاهزة + abstract methods توقيع بس
abstract class Shape
{
    // abstract method: توقيع بس، أي ابن مجبور ينفّذها
    abstract public function area(): float;

    // method جاهزة بكودها يتورثها كل الأولاد
    public function describe(): string
    {
        return static::class . ' مساحتها ' . $this->area();
    }
}

class Circle extends Shape
{
    public function __construct(private float $radius) {}

    public function area(): float
    {
        return 3.14159 * $this->radius ** 2;
    }
}

class Square extends Shape
{
    public function __construct(private float $side) {}

    public function area(): float
    {
        return $this->side ** 2;
    }
}

// new Shape(); // فكّ التعليق = Error: ممنوع object من abstract

echo (new Circle(2))->describe(), PHP_EOL;
echo (new Square(3))->describe(), PHP_EOL;

// في Laravel: الـ Controller الأساسي والـ Middleware abstracts
