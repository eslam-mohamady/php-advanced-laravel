<?php
// الدرس 12 - الملف 5: Facade - مش static عادي

// نسخة مكتفية بنفسها - كونتينر صغير محلي:
class App
{
    private static array $instances = [];

    public static function singleton(string $key, Closure $factory): void
    {
        self::$instances[$key] = $factory();
    }

    public static function make(string $key): mixed
    {
        return self::$instances[$key];
    }
}

// الخدمة الحقيقية
class CacheService
{
    private array $store = [];

    public function get(string $key): mixed
    {
        return $this->store[$key] ?? null;
    }

    public function put(string $key, mixed $value): void
    {
        $this->store[$key] = $value;
    }
}

// الـ facade: شكلها static calls بس ده غلط
// proxy بيوصل النداء لأوبجيكت حقيقي محلول من الكونتينر
class Cache
{
    public static function __callStatic(string $method, array $args): mixed
    {
        // النداء بيتوجه للأوبجيكت الحقيقي - dependency injection كامل تحت الغطا
        return App::make('cache')->$method(...$args);
    }
}

App::singleton('cache', fn () => new CacheService());

// الشكل الجميل اللي بتكتبه كل يوم:
Cache::put('user_1', 'إسلام');
echo Cache::get('user_1'), PHP_EOL;

// الفايدة: تقدر تبدّل التنفيذة من الكونتينر من غير ما كودك يتغير
// والتست: Cache::shouldReceive في Laravel بيستغل نفس النقطة
