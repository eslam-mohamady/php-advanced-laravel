<?php
// الدرس 6 - الملف 5: الـ Container - قلب Laravel (نسخة مبسطة شغالة)

// بيدير الـ objects والـ dependencies
class Container
{
    private array $bindings = [];
    private array $instances = [];

    // bind: علّمه interface أو اسم يبني class معين
    public function bind(string $abstract, string|Closure $concrete): void
    {
        $this->bindings[$abstract] = $concrete;
    }

    // singleton: نفس النسخة كل مرة
    public function singleton(string $abstract, string|Closure $concrete): void
    {
        $this->bindings[$abstract] = function () use ($abstract, $concrete) {
            return $this->instances[$abstract]
                ??= ($concrete instanceof Closure ? $concrete() : $this->build($concrete));
        };
    }

    // make: اطلب الـ object فعلياً
    public function make(string $abstract): object
    {
        if (isset($this->bindings[$abstract])) {
            $concrete = $this->bindings[$abstract];
            return $concrete instanceof Closure ? $concrete() : $this->build($concrete);
        }

        // auto resolution بالـ Reflection
        return $this->build($abstract);
    }

    private function build(string $class): object
    {
        // يفتح ReflectionClass ويقرا الـ constructor
        $ref = new ReflectionClass($class);
        $constructor = $ref->getConstructor();

        if ($constructor === null) {
            return new $class();
        }

        $deps = [];
        foreach ($constructor->getParameters() as $param) {
            $type = $param->getType();

            // نوعه class؟ اعمله resolve بشكل recursive لحد ما الشجرة تتبني
            if ($type instanceof ReflectionNamedType && ! $type->isBuiltin()) {
                $deps[] = $this->make($type->getName());
            } elseif ($param->isDefaultValueAvailable()) {
                // string أو int؟ خد الافتراضي - مش هيخمن
                $deps[] = $param->getDefaultValue();
            } else {
                throw new RuntimeException("مش عارف أبني {$param->getName()} في {$class}");
            }
        }

        return $ref->newInstanceArgs($deps);
    }
}

// ====== التطبيق ======
interface Mailer
{
    public function send(string $to, string $body): void;
}

class SmtpMailer implements Mailer
{
    public function send(string $to, string $body): void
    {
        echo "SMTP: {$body} -> {$to}", PHP_EOL;
    }
}

class WelcomeService
{
    // الـ dependencies واضحة في الـ constructor
    public function __construct(private Mailer $mailer) {}

    public function welcome(string $email): void
    {
        $this->mailer->send($email, 'أهلاً بيك!');
    }
}

$app = new Container();

// علّم الكونتينر: حد يطلب Mailer؟ ابني SmtpMailer
$app->bind(Mailer::class, SmtpMailer::class);

// make بيقرا بالـ Reflection ويبني لوحده - ولا new واحدة بإيدك
$service = $app->make(WelcomeService::class);
$service->welcome('eslam@example.com');

// singleton: نفس النسخة كل مرة
$app->singleton('config', fn () => (object) ['env' => 'production']);
var_dump($app->make('config') === $app->make('config')); // true
