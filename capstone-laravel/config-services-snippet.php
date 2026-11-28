<?php
// ضيف المقطع ده جوا config/services.php في المشروع
// (الملف هنا مكتوب كامل عشان يفضل PHP صحيح، بس اللي هتنسخه هو الـ 'stripe' => [...] جوه الـ return)

return [
    'stripe' => [
        'key' => env('STRIPE_KEY', 'sk_test_123'),
    ],
];
