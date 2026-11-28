<?php
// الدرس 9 - الملف 2: SplPriorityQueue و SplHeap

// العناصر بتطلع حسب الأولوية مش ترتيب الوصول
$tickets = new SplPriorityQueue();
$tickets->insert('تذكرة: سؤال عن الأسعار', 1);
$tickets->insert('تذكرة: سيرفر واقع', 100);
$tickets->insert('تذكرة: طلب ميزة', 5);

echo $tickets->extract(), PHP_EOL; // سيرفر واقع (أولوية 100)
echo $tickets->extract(), PHP_EOL; // طلب ميزة (5)
echo $tickets->extract(), PHP_EOL; // سؤال (1)

// SplHeap: أعلى قيمة في المقدمة دايماً
$heap = new SplMaxHeap();
$heap->insert(10);
$heap->insert(50);
$heap->insert(30);
echo $heap->top(), PHP_EOL; // 50

// جاهزة أفضل من heap تبنيه بإيدك
