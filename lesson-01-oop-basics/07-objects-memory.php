<?php
// الدرس 1 - الملف 7: الـ objects في الذاكرة

class Order
{
    public string $status = 'جديد';
}

$order = new Order();

// الـ object بيتنقل بالمرجع مش بالنسخ
// متغيرين بيشاوروا على نفس الـ object
$alias = $order;
$alias->status = 'اتشحن';

echo $order->status, PHP_EOL; // اتشحن - الأصل اتأثر!

// عايز نسخة مستقلة؟ clone
$copy = clone $order;
$copy->status = 'اتلغى';

echo $order->status, PHP_EOL; // لسه "اتشحن"
echo $copy->status, PHP_EOL;  // اتلغى

// == بتقارن المحتوى، === بتقارن الهوية (نفس الـ object في الذاكرة؟)
$a = new Order();
$b = new Order();
var_dump($a == $b);        // true - نفس المحتوى
var_dump($a === $b);       // false - مش نفس الـ object
var_dump($order === $alias); // true - نفس الـ object
