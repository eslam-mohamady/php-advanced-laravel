<?php
// الدرس 7 - الملف 4: Custom exceptions - لغة المشروع

// كلاس بيمتد Exception وخلاص - اسم يوصف الغلط نفسه
class InsufficientStockException extends Exception
{
    // constructor يخزن بيانات الموقف
    public function __construct(
        private string $product,
        private int $requested,
        private int $available,
    ) {
        parent::__construct("المنتج {$product}: مطلوب {$requested} والمتاح {$available}");
    }

    // method بترجع تفاصيل منظمة للـ log
    public function context(): array
    {
        return [
            'product' => $this->product,
            'requested' => $this->requested,
            'available' => $this->available,
        ];
    }
}

function addToCart(string $product, int $qty, int $stock): void
{
    // ارمي domain exceptions مش رسائل نصية
    if ($qty > $stock) {
        throw new InsufficientStockException($product, $qty, $stock);
    }
    echo "اتضاف {$qty} من {$product} للسلة", PHP_EOL;
}

try {
    addToCart('كيبورد', 5, 2);
} catch (InsufficientStockException $e) {
    // catch دقيق لكل غلطة لوحدها
    echo 'للمستخدم: الكمية مش متاحة حالياً', PHP_EOL;   // رسالة المستخدم
    print_r($e->context());                              // تفاصيل الـ log
    // الغلطة بقت معلومة منظمة مش سطر أحمر
}
