<?php
// الدرس 10 - الملف 1: يا زمن الجميل - الـ require لكل ملف

// كل كلاس في ملف و require لكل واحد
// والترتيب كان مهم: الأب قبل الابن
// نسيان ملف يعني fatal error في النص
require __DIR__ . '/src/Models/User.php';
require __DIR__ . '/src/Services/Greeter.php';

use App\Models\User;
use App\Services\Greeter;

echo (new Greeter())->greet(new User('إسلام')), PHP_EOL;

// المشاكل: ملفات بتتقري من غير فايدة، وترتيب حساس، ونسيان قاتل
// الحل في الملف الجاي: lazy loading للكلاسات
