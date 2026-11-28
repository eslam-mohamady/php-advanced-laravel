<?php
// الدرس 3 - الملف 2: تعارض الـ traits (insteadof + as)

trait HelloArabic
{
    public function hello(): string
    {
        return 'أهلاً';
    }
}

trait HelloEnglish
{
    public function hello(): string
    {
        return 'Hello';
    }
}

class Greeter
{
    // traitين عندهم نفس الـ method؟ PHP بيرفض يخمّن: حلّها بنفسك
    use HelloArabic, HelloEnglish {
        // insteadof: خدها من trait فلان مش التاني
        HelloArabic::hello insteadof HelloEnglish;
        // as: alias باسم مختلف (وتقدر تغيّر visibility كمان)
        HelloEnglish::hello as helloEn;
    }
}

$g = new Greeter();
echo $g->hello(), PHP_EOL;    // أهلاً
echo $g->helloEn(), PHP_EOL;  // Hello
