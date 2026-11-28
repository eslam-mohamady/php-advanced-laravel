<?php
// الدرس 10 - الملف 3: خريطة classmap - فكرة composer dump-autoload -o

// composer optimize بيحوّل PSR-4 لـ classmap: lookup مباشر في array
// من غير دوران في الملفات خالص
function buildClassmap(string $dir): array
{
    $map = [];
    $tree = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($tree as $file) {
        if ($file->getExtension() !== 'php') {
            continue;
        }
        // نطلّع الـ namespace والكلاس من الملف
        $code = file_get_contents($file->getPathname());
        preg_match('/^\s*namespace\s+([^;]+);/m', $code, $ns); // ^ عشان منطابقش كلمة namespace جوا تعليق
        preg_match('/class\s+(\w+)/', $code, $cl);
        $fqcn = $ns[1] . '\\' . $cl[1];
        $map[$fqcn] = $file->getPathname();
    }
    return $map;
}

$classmap = buildClassmap(__DIR__ . '/src');
print_r($classmap);

// autoloader بيقرا من الخريطة مباشرة
spl_autoload_register(function (string $class) use ($classmap) {
    if (isset($classmap[$class])) {
        require $classmap[$class];
    }
});

echo (new App\Services\Greeter())->greet(new App\Models\User('إسلام')), PHP_EOL;

// ملاحظة: كلاس جديد محتاج إعادة بناء الخريطة (composer dump-autoload)
// autoload-dev للتطوير بس زي التستات
// files للـ functions العادية، classmap للمشاريع القديمة
