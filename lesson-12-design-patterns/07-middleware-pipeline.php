<?php
// الدرس 12 - الملف 7: Middleware - decorator متنكر (pipeline)

// العملية بتتلف بطبقات - كل طبقة بتضيف سلوك قبل أو بعد
// وكل طبقة مسؤولة عن حاجة واحدة

class Request
{
    public function __construct(
        public string $path,
        public ?string $token = null,
        public array $log = [],
    ) {}
}

// طبقة 1: auth
$auth = function (Request $req, callable $next) {
    if ($req->token !== 'secret') {
        return '403 ممنوع';
    }
    $req->log[] = 'عدّى الـ auth';
    return $next($req);
};

// طبقة 2: rate limiting
$rateLimit = function (Request $req, callable $next) {
    $req->log[] = 'عدّى الـ rate limit';
    return $next($req);
};

// قلب التطبيق
$app = function (Request $req) {
    return "200: محتوى {$req->path}";
};

// بناء الـ pipeline من جوّا لبرّا
function pipeline(array $middlewares, callable $core): callable
{
    return array_reduce(
        array_reverse($middlewares),
        fn ($next, $middleware) => fn ($req) => $middleware($req, $next),
        $core
    );
}

$handler = pipeline([$auth, $rateLimit], $app);

// طلب من غير توكن
echo $handler(new Request('/dashboard')), PHP_EOL;

// طلب سليم: عدّى على الطبقات واحدة واحدة
$req = new Request('/dashboard', token: 'secret');
echo $handler($req), PHP_EOL;
print_r($req->log);

// في Laravel: Route::middleware(['auth']);
// auth وصلاحيات و rate limiting كلهم طبقات من دي
