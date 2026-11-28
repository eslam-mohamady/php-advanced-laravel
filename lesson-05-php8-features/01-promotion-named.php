<?php
// الدرس 5 - الملف 1: constructor promotion و named arguments

// قبل PHP 8: تعريف properties + parameters + تعيين يدوي (تمانية أسطر لكل property)
// دلوقتي: الـ visibility جوا الـ constructor و PHP بتعمل كل حاجة
class CreateUserDto
{
    public function __construct(
        public string $name,
        public string $email,
        private int $age = 18,
    ) {}
}

// named arguments: اكتب اسم كل parameter وقيمته - وسيب اللي عنده default
$dto = new CreateUserDto(
    name: 'إسلام',
    email: 'eslam@example.com',
);

echo "{$dto->name} - {$dto->email}", PHP_EOL;

// مثال function عادية
function paginate(int $page = 1, int $limit = 15, string $sort = 'id'): string
{
    return "صفحة {$page}، عدد {$limit}، ترتيب {$sort}";
}

// بالاسم مش بالترتيب
echo paginate(sort: 'name', limit: 10), PHP_EOL;

// انتبه: أسماء الـ parameters بقت جزء من الـ interface
// تغيير اسم parameter في مكتبة = كسر لكود بيستخدم named arguments
