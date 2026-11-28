<?php
// الدرس 1 - الملف 3: الـ Visibility (public / protected / private)

class BankAccount
{
    public string $owner;            // public: أي حد يوصلها
    protected float $balance = 0;    // protected: الـ class وأولاده بس
    private string $pin;             // private: الـ class نفسه بس

    public function __construct(string $owner, string $pin)
    {
        $this->owner = $owner;
        $this->pin = $pin;
    }

    // الفكرة: حماية التفاصيل الداخلية = encapsulation
    // مينفعش حد يغيّر الرصيد على طول، لازم يعدي من بوابة
    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('المبلغ لازم يكون موجب');
        }
        $this->balance += $amount;
    }

    public function balanceFor(string $pin): float
    {
        if ($pin !== $this->pin) {
            throw new RuntimeException('الرقم السري غلط');
        }
        return $this->balance;
    }
}

$account = new BankAccount('إسلام', '1234');
$account->deposit(500);

echo $account->owner, PHP_EOL;              // public شغالة
echo $account->balanceFor('1234'), PHP_EOL; // من البوابة الرسمية

// جرّب تفتح التعليق عن السطور دي وهتاخد Error:
// echo $account->balance;   // protected: ممنوع من برّا
// echo $account->pin;       // private: ممنوع من برّا

// في Laravel بتشوف ده كل يوم:
// protected $fillable = ['name', 'price'];
