<?php
// الدرس 6 - الملف 3: self مقابل static - late static binding

#[\AllowDynamicProperties] // create بتعيّن properties ديناميكية زي Eloquent بالظبط
class Model
{
    // self: بتتحل وقت كتابة الكود على الأب (Model دايماً)
    public static function whoSelf(): string
    {
        return self::class;
    }

    // static: بتتحل وقت التشغيل على اللي نادى فعلاً
    // الـ binding بيتأخر لحد التشغيل
    public static function whoStatic(): string
    {
        return static::class;
    }

    // سر Eloquent كله: new static بيعمل object من اللي ناداك
    public static function create(array $data): static
    {
        $model = new static();
        foreach ($data as $k => $v) {
            $model->$k = $v;
        }
        echo "create في ", static::class, PHP_EOL;
        return $model;
    }
}

class User extends Model {}
class Product extends Model {}

// سطر واحد فرقه كبير أوي
echo User::whoSelf(), PHP_EOL;    // Model
echo User::whoStatic(), PHP_EOL;  // User

// create متورثة من Model مش مكتوبة عندك - وبتشتغل صح لكل model
$user = User::create(['name' => 'إسلام']);
echo get_class($user), ' - ', $user->name, PHP_EOL;

Product::create(['title' => 'كيبورد']);
