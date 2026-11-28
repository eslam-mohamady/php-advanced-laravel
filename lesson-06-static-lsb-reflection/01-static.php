<?php
// الدرس 6 - الملف 1: static بمعناها الحقيقي

class Cache
{
    // نسخة واحدة مهما عملت objects
    private static array $store = [];

    // بتتنادى من غير object خالص - وجوا الكلاس بـ self::
    public static function put(string $key, mixed $value): void
    {
        self::$store[$key] = $value;
    }

    public static function get(string $key): mixed
    {
        return self::$store[$key] ?? null;
    }
}

Cache::put('user_1', 'إسلام');
echo Cache::get('user_1'), PHP_EOL;

// من object عادي برضه بتشوف نفس المخزن المشترك
$cache = new Cache();
echo $cache::get('user_1'), PHP_EOL;

// للعدادات والـ cache المشتركة والـ helpers
// في Laravel: Model::all() شكلها static بس هي Facade متنكرة (ملف 12 في الدرس 12)
