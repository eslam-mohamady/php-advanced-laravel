<?php
// الدرس 1 - الملف 5: الوراثة extends

class Model
{
    // الأب عنده شغل جاهز
    public function save(): void
    {
        echo "حفظ في قاعدة البيانات: ", static::class, PHP_EOL;
    }

    public function table(): string
    {
        return 'default_table';
    }
}

// extends: الكلاس يرث كل حاجة من أبوه
class Product extends Model
{
    // overriding: تغيّر شغل method ورثتها
    public function table(): string
    {
        // parent:: بتنادي النسخة الأصلية لو حبيت تبني عليها
        return 'products';
    }
}

$product = new Product();
$product->save();                 // اتورثت من Model من غير سطر كود
echo $product->table(), PHP_EOL;  // النسخة المعدّلة

// مثال الحياة: الـ Model بتاعك في Laravel بيرث مئات الـ methods
// class Product extends Model {}
