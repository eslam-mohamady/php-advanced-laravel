<?php
// الدرس 5 - الملف 3: nullsafe operator - حماية من الـ null

class User
{
    public function __construct(public ?Address $address = null) {}
}

class Address
{
    public function __construct(public ?string $country = null) {}
}

// علامة استفهام وسهم بدل شروط مملة
// لو القيمة null النتيجة null من غير error
$user = new User(null);
var_dump($user?->address?->country); // null - السلسلة وقفت عند أول null

$user2 = new User(new Address('مصر'));
var_dump($user2?->address?->country); // مصر

// انتبه: مش مخدر - الغلط المنطقي لازم يفشل بصوت عالي
// ممنوع في الكتابة: $user?->name = 'x'  // Error
