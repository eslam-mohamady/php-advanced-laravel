<?php
// الدرس 11 - الملف 3: ضريبة Octane - تسريب الحالة

// موديل الـ application server (Octane / RoadRunner / Swoole):
// التطبيق يقلع مرة ويفضل عايش - مفيش إقلاع لكل طلب
// بس الحالة بتفضل بين الطلبات!

class Cart
{
    // static أو singleton قديم = تسريب
    private static array $items = [];

    public static function add(string $item): void
    {
        self::$items[] = $item;
    }

    public static function items(): array
    {
        return self::$items;
    }
}

// محاكاة طلبين ورا بعض على نفس الـ worker
function handleRequest(string $user, string $item): void
{
    Cart::add($item);
    echo "طلب {$user}: السلة فيها ", count(Cart::items()), ' حاجة', PHP_EOL;
}

handleRequest('إسلام', 'كيبورد');
handleRequest('منى', 'ماوس'); // بيانات إسلام ظهرت لمنى!

// الحل: خزّن في الـ request أو الـ container بس، مش في static
// Octane بيعمل flush للكونتينر بين الطلبات
class RequestScopedCart
{
    private array $items = [];

    public function add(string $item): void
    {
        $this->items[] = $item;
    }

    public function count(): int
    {
        return count($this->items);
    }
}

echo '--- بالطريقة الصح:', PHP_EOL;
foreach ([['إسلام', 'كيبورد'], ['منى', 'ماوس']] as [$user, $item]) {
    // كل طلب ليه instance جديدة
    $cart = new RequestScopedCart();
    $cart->add($item);
    echo "طلب {$user}: السلة فيها {$cart->count()} حاجة", PHP_EOL;
}
