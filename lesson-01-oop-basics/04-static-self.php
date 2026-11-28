<?php
// الدرس 1 - الملف 4: static و self

class OrderCounter
{
    // static property واحدة مشتركة بين كل النسخ
    private static int $count = 0;

    public function __construct()
    {
        // من جوّا الـ class: self::
        self::$count++;
    }

    // static method بتتنادى من الـ class مباشرة - مفيش $this جواها
    public static function count(): int
    {
        return self::$count;
    }
}

new OrderCounter();
new OrderCounter();
new OrderCounter();

// اتنادت من الـ class نفسه، مش من object
echo 'عدد الأوردرات: ', OrderCounter::count(), PHP_EOL;

// في Laravel شكل الـ static مألوف: User::find(1)
// بس انتبه: ده Facade مش static حقيقي (هنتكلم عنه في درس 6 و 12)
