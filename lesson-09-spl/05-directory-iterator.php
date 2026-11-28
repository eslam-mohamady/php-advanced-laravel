<?php
// الدرس 9 - الملف 5: DirectoryIterator - تصفح المجلدات

// foreach على المجلد علطول - كل عنصر SplFileInfo
$dir = new DirectoryIterator(dirname(__DIR__));

foreach ($dir as $file) {
    if ($file->isDot()) {
        continue;
    }
    $type = $file->isDir() ? 'مجلد' : 'ملف';
    echo "{$type}: {$file->getFilename()}", PHP_EOL;
}

// RecursiveDirectoryIterator بيغطي الشجرة كلها
echo '--- كل ملفات الـ php في الكورس:', PHP_EOL;
$tree = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator(dirname(__DIR__), FilesystemIterator::SKIP_DOTS)
);

$count = 0;
foreach ($tree as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $count++;
    }
}
echo "عدد ملفات PHP: {$count}", PHP_EOL;
// Symfony Finder مبني على نفس الفكرة
