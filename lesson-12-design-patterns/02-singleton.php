<?php
// الدرس 12 - الملف 2: Singleton Pattern

// أوبجيكت واحد بس في التطبيق كله
class Container
{
    private array $instances = [];
    private array $bindings = [];

    // bind: كل مرة نسخة جديدة
    public function bind(string $key, Closure $factory): void
    {
        $this->bindings[$key] = ['factory' => $factory, 'shared' => false];
    }

    // singleton: أول مرة يتبني ويتخزن، وكل طلب بعد كده يرجع نفسه
    public function singleton(string $key, Closure $factory): void
    {
        $this->bindings[$key] = ['factory' => $factory, 'shared' => true];
    }

    public function make(string $key): mixed
    {
        $binding = $this->bindings[$key];
        if ($binding['shared']) {
            return $this->instances[$key] ??= ($binding['factory'])();
        }
        return ($binding['factory'])();
    }
}

$app = new Container();

$app->bind('logger', fn () => new stdClass());
$app->singleton('cache', fn () => new stdClass());

var_dump($app->make('logger') === $app->make('logger')); // false - نسخة جديدة
var_dump($app->make('cache') === $app->make('cache'));   // true - نفس النسخة

// في Laravel: الكاش والكونفيج والداتابيس كونكشن مسجلين singleton
// تحذير Octane: الحالة المشتركة بتتسرب بين الطلبات (درس 11)
