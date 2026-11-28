<?php
// الدرس 3 - الملف 3: الـ magic methods - __get و __set

// PHP بيناديها لوحدها في مواقف معينة
class User
{
    // البيانات الحقيقية مخبأة جوا array
    private array $attributes = [];
    private array $allowed = ['name', 'email'];

    // __set: كتابة في property مش موجودة (أو مش متاحة)
    public function __set(string $key, mixed $value): void
    {
        if (! in_array($key, $this->allowed)) {
            throw new InvalidArgumentException("ممنوع تكتب {$key}");
        }
        $this->attributes[$key] = $value;
    }

    // __get: قراءة property مش موجودة
    public function __get(string $key): mixed
    {
        return $this->attributes[$key] ?? null;
    }

    // __isset بيكمّل الصورة
    public function __isset(string $key): bool
    {
        return isset($this->attributes[$key]);
    }
}

$user = new User();

// برّا حاسس إنها properties حقيقية - properties وهمية
$user->name = 'إسلام';        // __set اشتغلت
$user->email = 'e@example.com';

echo $user->name, PHP_EOL;    // __get اشتغلت
echo $user->email, PHP_EOL;
var_dump(isset($user->name)); // __isset

// $user->password = 'x'; // فكّ التعليق = Exception من __set
