<?php
// الدرس 10 - الملف 2: نبني autoloader بإيدينا من الصفر

// spl_autoload_register: خطاف - اللغة بتنده عليه لما كلاس مش متعرف
// بتستلم الاسم الكامل بالـ namespace
spl_autoload_register(function (string $class) {
    // PSR-4: جذر namespace بيتربط بفولدر
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/src/';

    // الكلاس من جذرنا؟
    if (! str_starts_with($class, $prefix)) {
        return;
    }

    // نشيل الجذر ونحوّل الفواصل لفواصل فولدرات
    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';

    // require لو الملف موجود
    if (file_exists($file)) {
        echo "(autoload: {$class} <- {$file})", PHP_EOL;
        require $file;
    }
});

// مفيش require لأي كلاس - بيتلحق وقت الطلب بس
$user = new App\Models\User('إسلام');
echo (new App\Services\Greeter())->greet($user), PHP_EOL;

// عشر سطور: convention وخطاف وخريطة - دي فكرة vendor/autoload.php نفسها
// حالة الحروف مهمة على لينكس: User.php مش user.php
