<?php
// الدرس 5 - الملف 4: enums (PHP 8.1)

// backed enum: كل حالة ليها قيمة scalar
enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Shipped = 'shipped';

    // methods عادية جوا الـ enum
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'في الانتظار',
            self::Paid => 'مدفوع',
            self::Shipped => 'اتشحن',
        };
    }
}

// من القيمة الخام للـ enum
$status = OrderStatus::from('paid');
echo $status->label(), PHP_EOL;
echo $status->value, PHP_EOL;

// tryFrom بترجع null بدل Error
var_dump(OrderStatus::tryFrom('cancelled'));

// pure enum: أسماء بس من غير قيم
enum Direction
{
    case Up;
    case Down;
}

// validation في Laravel بقاعدة enum جاهزة: 'status' => new Rule(Enum::class)
// و Eloquent cast بيرجع enum object مش string
