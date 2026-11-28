<?php
// الكابستون - التطبيق الكامل: mini framework core شغال
// بيجمع: Container + Reflection + Events + Pipeline + Config
// ورايحين على نفس الفكرة في نسخة Laravel الحقيقية (capstone-laravel)

require __DIR__ . '/src/Container.php';
require __DIR__ . '/src/EventDispatcher.php';
require __DIR__ . '/src/Config.php';
require __DIR__ . '/src/Pipeline.php';
require __DIR__ . '/src/Request.php';

use MiniFramework\Container;
use MiniFramework\Config;
use MiniFramework\EventDispatcher;
use MiniFramework\Pipeline;
use MiniFramework\Request;

// ====== خدمات التطبيق ======
interface PaymentGateway
{
    public function charge(float $amount): string;
}

class FakeStripeGateway implements PaymentGateway
{
    public function __construct(private Config $config) {}

    public function charge(float $amount): string
    {
        $key = $this->config->get('services.stripe.key');
        return "شحن {$amount} جنيه عبر Stripe (مفتاح: {$key})";
    }
}

class OrderService
{
    // الـ dependencies بتتحل لوحدها بالـ Reflection
    public function __construct(
        private PaymentGateway $gateway,
        private EventDispatcher $events,
    ) {}

    public function place(string $user, float $amount): string
    {
        $result = $this->gateway->charge($amount);
        // حدث بيتبعت - المستمعين مش لازم نعرفهم هنا
        $this->events->dispatch('order.placed', ['user' => $user, 'amount' => $amount]);
        return $result;
    }
}

class OrderController
{
    public function __construct(private OrderService $orders) {}

    public function store(Request $request): string
    {
        return $this->orders->place('إسلام', 250.0);
    }
}

// ====== الإقلاع (bootstrap) ======
$app = new Container();

$app->singleton(Config::class, fn () => new Config([
    'app' => ['name' => 'متجري', 'env' => 'production'],
    'services' => ['stripe' => ['key' => 'sk_test_123']],
]));

$app->singleton(EventDispatcher::class, fn () => new EventDispatcher());

// علّم الكونتينر: حد يطلب PaymentGateway؟ ابني FakeStripeGateway
$app->bind(PaymentGateway::class, FakeStripeGateway::class);

// سجّل مستمعين للحدث
$events = $app->make(EventDispatcher::class);
$events->listen('order.placed', function ($payload) {
    echo "[حدث] أوردر جديد من {$payload['user']} بمبلغ {$payload['amount']}", PHP_EOL;
});

// ====== الـ middlewares ======
$auth = function (Request $req, callable $next) {
    if ($req->bearerToken() !== 'token-123') {
        return 'HTTP 403: ممنوع - سجّل دخول الأول';
    }
    $req->log[] = 'auth';
    return $next($req);
};

$logger = function (Request $req, callable $next) {
    $req->log[] = 'logger';
    $response = $next($req);
    echo '[LOG] طلب ', $req->method, ' ', $req->path, PHP_EOL;
    return $response;
};

// ====== معالجة طلب حقيقي ======
$request = new Request('POST', '/orders', ['Authorization' => 'Bearer token-123']);

// الكنترولر نفسه اتحل من الكونتينر بكل شجرته
$controller = $app->make(OrderController::class);

$response = (new Pipeline())
    ->through([$logger, $auth])
    ->run($request, fn (Request $req) => $controller->store($req));

echo $response, PHP_EOL;
echo 'الطبقات اللي عدّى عليها: ', implode(' -> ', $request->log), PHP_EOL;

// طلب من غير توكن
$bad = new Request('POST', '/orders');
echo (new Pipeline())->through([$auth])->run($bad, fn ($r) => 'مش هيوصل'), PHP_EOL;
