<?php
// الدرس 9 - الملف 1: SplStack و SplQueue
// مكتبة مدمجة في اللغة من غير composer

// الـ stack: آخر ما يدخل أول ما يطلع (LIFO)
// undo في محرر نصوص وتتبع nested tags
$undo = new SplStack();
$undo->push('كتابة عنوان');
$undo->push('حذف سطر');
$undo->push('تنسيق');

echo $undo->pop(), PHP_EOL; // تنسيق
echo $undo->pop(), PHP_EOL; // حذف سطر

// الـ queue: أول ما يدخل أول ما يطلع (FIFO) - زي طابور البنك
// مهام ورسائل وطلبات بالترتيب - نفس فكرة الـ queue system في Laravel
$jobs = new SplQueue();
$jobs->enqueue('إرسال إيميل');
$jobs->enqueue('توليد PDF');
$jobs->enqueue('نسخة احتياطية');

echo $jobs->dequeue(), PHP_EOL; // إرسال إيميل
echo $jobs->count(), PHP_EOL;   // 2
