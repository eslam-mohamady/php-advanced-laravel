<?php
// الدرس 1 - الملف 2: __construct و __destruct

class DatabaseConnection
{
    public function __construct(private string $host)
    {
        // __construct() بتشتغل أول ما تعمل new
        // مهمتها تجهّز الـ object قبل الاستخدام
        echo "اتفتح اتصال بـ {$this->host}", PHP_EOL;
    }

    public function query(string $sql): void
    {
        echo "تنفيذ: {$sql}", PHP_EOL;
    }

    public function __destruct()
    {
        // __destruct() بتشتغل عند انتهاء الـ object (آخر السكريبت أو لما يتمسح)
        echo "اتقفل اتصال {$this->host}", PHP_EOL;
    }
}

$db = new DatabaseConnection('localhost');
$db->query('SELECT * FROM users');

// في Laravel: الـ constructor في الـ Controller بيستقبل الـ dependencies:
// public function __construct(Service $s) {}
// والـ Container هو اللي بيملاها (هنشوفه في درس 6)

echo "نهاية السكريبت", PHP_EOL;
// لاحظ: __destruct بتتنادى بعد السطر ده
