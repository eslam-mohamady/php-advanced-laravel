<?php
// الدرس 1 - الملف 1: الـ class والـ object
// الـ class تصميم (blueprint)، والـ object نسخة حقيقية منه اتبنت بكلمة new

class Product
{
    // properties = بيانات النسخة
    public string $name;
    public float $price;

    // methods = وظائف النسخة
    public function describe(): string
    {
        // $this بتوصل لبيانات النسخة الحالية من جوّا
        return "{$this->name} بسعر {$this->price} جنيه";
    }
}

// new هي اللي بتبني النسخة
$product = new Product();
$product->name = 'كيبورد ميكانيكي';
$product->price = 1500;

echo $product->describe(), PHP_EOL;

// كل object نسخة مستقلة ببياناتها
$other = new Product();
$other->name = 'ماوس';
$other->price = 300;

echo $other->describe(), PHP_EOL;
echo $product->describe(), PHP_EOL; // بيانات الأول ما اتأثرتش
