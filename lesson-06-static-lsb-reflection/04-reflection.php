<?php
// الدرس 6 - الملف 4: Reflection - الكود بيفحص نفسه

class UserService
{
    public function __construct(
        private Logger $logger,
        private int $retries = 3,
    ) {}

    public function register(string $name): void {}
}

class Logger
{
    public function info(string $msg): void {}
}

// ReflectionClass يوصف أي class بالكامل
$ref = new ReflectionClass(UserService::class);

echo 'الكلاس: ', $ref->getName(), PHP_EOL;
echo 'الـ constructor:', PHP_EOL;

// نقرا الـ constructor ونسأل كل parameter: نوعك إيه؟
foreach ($ref->getConstructor()->getParameters() as $param) {
    $type = $param->getType();
    $typeName = $type instanceof ReflectionNamedType ? $type->getName() : '?';
    $default = $param->isDefaultValueAvailable()
        ? ' (افتراضي: ' . var_export($param->getDefaultValue(), true) . ')'
        : '';
    echo "  - {$param->getName()}: {$typeName}{$default}", PHP_EOL;
}

// تعمل object وتنادي methods من غير new التقليدي
$logger = $ref->newInstance(new Logger());
echo 'اتعمل object من: ', get_class($logger), PHP_EOL;
