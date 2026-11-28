<?php
// الدرس 4 - الملف 3: arrow functions و first class callables

$nums = [1, 2, 3, 4, 5];

// arrow function: fn وبعدين سهم
// بتمسك متغيرات براها لوحدها من غير use
// جسمها سطر واحد بيرجع قيمة بس
$doubled = array_map(fn ($n) => $n * 2, $nums);
print_r($doubled);

$factor = 10;
$scaled = array_map(fn ($n) => $n * $factor, $nums); // $factor دخلت لوحدها
print_r($scaled);

// first class callables (PHP 8.1): تلات نقط بتحول أي function لـ closure
$strlen = strlen(...);
echo $strlen('أهلاً'), PHP_EOL;

// نفس الفكرة على الـ methods
class Formatter
{
    public function upper(string $s): string
    {
        return mb_strtoupper($s);
    }

    public static function slug(string $s): string
    {
        return str_replace(' ', '-', $s);
    }
}

$f = new Formatter();
$upper = $f->upper(...);
echo $upper('hello'), PHP_EOL;

$slug = Formatter::slug(...);
echo $slug('خبر عاجل جداً'), PHP_EOL;

// بتختصر closures يدوية كتير:
// array_map(fn ($s) => strlen($s), $arr)  ==>  array_map(strlen(...), $arr)
$lengths = array_map(strlen(...), ['php', 'laravel', 'framework']);
print_r($lengths);
