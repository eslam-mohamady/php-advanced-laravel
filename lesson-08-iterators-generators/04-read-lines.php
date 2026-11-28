<?php
// الدرس 8 - الملف 4: مثال حقيقي - قراءة ملف ضخم سطر سطر

// نعمل ملف تجريبي الأول
$path = sys_get_temp_dir() . '/big_log.txt';
$lines = [];
for ($i = 1; $i <= 50000; $i++) {
    $lines[] = "سطر رقم {$i}: حدث تجريبي";
}
file_put_contents($path, implode(PHP_EOL, $lines));

function readLines(string $path): Generator
{
    $handle = fopen($path, 'r');
    try {
        while (($line = fgets($handle)) !== false) {
            // كل سطر يتعمله yield في اللحظة
            // الذاكرة شايلة سطر واحد بس
            yield rtrim($line);
        }
    } finally {
        fclose($handle);
    }
}

$count = 0;
foreach (readLines($path) as $line) {
    $count++;
    if ($count <= 2) {
        echo $line, PHP_EOL;
    }
}
echo "قرينا {$count} سطر", PHP_EOL;
echo 'الذاكرة المستخدمة: ', round(memory_get_usage(true) / 1024 / 1024, 1), ' ميجا', PHP_EOL;

unlink($path);
