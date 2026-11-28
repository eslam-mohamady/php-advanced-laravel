<?php
// الدرس 3 - الملف 4: __call و __toString و __invoke

class QueryBuilder
{
    private array $wheres = [];

    // __call: method مش موجودة على الـ object
    // بتستقبل الاسم والـ arguments وتقرر
    public function __call(string $name, array $arguments): static
    {
        // Laravel: dynamic where بتتفك وتبني استعلام
        // whereName('إسلام') => where على عمود name
        if (str_starts_with($name, 'where')) {
            $column = strtolower(substr($name, 5));
            $this->wheres[$column] = $arguments[0];
            return $this;
        }
        throw new BadMethodCallException("الـ method {$name} مش موجودة");
    }

    public function get(): array
    {
        return $this->wheres;
    }
}

$query = (new QueryBuilder())->whereName('إسلام')->whereAge(26);
print_r($query->get());

class Money
{
    public function __construct(
        private int $amount,
        private string $currency = 'جنيه'
    ) {}

    // __toString: الـ object في سياق نصي بتديك string
    public function __toString(): string
    {
        return number_format($this->amount) . ' ' . $this->currency;
    }
}

// اتعامل كأنه string من غير ما تنادي حاجة
echo new Money(1500), PHP_EOL;

class SendInvoiceEmail
{
    // __invoke: الـ object يتنادى كأنه function
    public function __invoke(int $invoiceId): void
    {
        echo "إرسال إيميل للفاتورة {$invoiceId}", PHP_EOL;
    }
}

$job = new SendInvoiceEmail();
$job(42); // اتنادى كأنه function
// في Laravel: single action controllers مبنية على __invoke
