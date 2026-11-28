<?php
// الدرس 5 - الملف 6: union و intersection types و attributes

// union: أكتر من نوع مقبول بالعلامة |
function find(int|string $id): ?string
{
    return "دورنا على: {$id}";
}

echo find(5), PHP_EOL;
echo find('abc-123'), PHP_EOL;

// أنواع خاصة: false و never و static
function fail(): never
{
    // never: الـ function دي مش بترجع أبداً
    throw new RuntimeException('توقف كامل');
}

// intersection: interfaceين مع بعض بالعلامة &
interface HasId
{
    public function id(): int;
}

interface HasName
{
    public function name(): string;
}

class Customer implements HasId, HasName
{
    public function id(): int { return 1; }
    public function name(): string { return 'إسلام'; }
}

// لازم يحقق الاتنين
function printCard(HasId&HasName $entity): void
{
    echo "#{$entity->id()} - {$entity->name()}", PHP_EOL;
}

printCard(new Customer());

// attributes: metadata رسمية بدل الـ docblock comments زمان
// بتتقري وقت التشغيل بالـ Reflection
#[Attribute(Attribute::TARGET_METHOD)]
class Route
{
    public function __construct(public string $path) {}
}

class UserController
{
    #[Route('/users')]
    public function index(): void {}
}

$method = new ReflectionMethod(UserController::class, 'index');
$attrs = $method->getAttributes(Route::class);
$route = $attrs[0]->newInstance();
echo "المسار من الـ attribute: {$route->path}", PHP_EOL;
// معلومة عن الكود مش جوا الكود - كده الـ routers بتشتغل
