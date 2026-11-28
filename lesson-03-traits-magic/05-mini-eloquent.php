<?php
// الدرس 3 - الملف 5: سر $user->name - رحلة جوا Eloquent (نسخة مبسطة)

class Model
{
    protected array $attributes = [];

    // __get بتشتغل لما الـ property تكون مش موجودة
    public function __get(string $key): mixed
    {
        return $this->getAttribute($key);
    }

    // getAttribute بتدور بالترتيب - زي Eloquent بالظبط
    public function getAttribute(string $key): mixed
    {
        // 1) موجودة في attributes من قاعدة البيانات؟ رجّعها
        if (array_key_exists($key, $this->attributes)) {
            $value = $this->attributes[$key];

            // 2) عليها cast؟ حوّلها
            $castMethod = 'cast' . ucfirst($key);
            if (method_exists($this, $castMethod)) {
                return $this->$castMethod($value);
            }
            return $value;
        }

        // 3) method بنفس الاسم = relation؟ نفّذها وخزّن نتيجتها
        if (method_exists($this, $key)) {
            return $this->attributes[$key] = $this->$key();
        }

        return null;
    }
}

class User extends Model
{
    // جاية من قاعدة البيانات
    protected array $attributes = [
        'name' => 'إسلام',
        'is_admin' => '1', // متخزنة string في الداتابيز
    ];

    // cast: حوّل القيمة الخام لنوعها الحقيقي
    protected function castIsAdmin(mixed $value): bool
    {
        return (bool) $value;
    }

    // relation: method بنفس الاسم
    public function posts(): array
    {
        echo '  (استعلام: هات بوستات اليوزر)', PHP_EOL;
        return ['بوست 1', 'بوست 2'];
    }
}

$user = new User();
echo $user->name, PHP_EOL;   // من attributes مباشرة
var_dump($user->is_admin);   // bool بعد الـ cast
print_r($user->posts);       // relation اتنفذت واتخزنت
print_r($user->posts);       // المرة دي من غير استعلام جديد
