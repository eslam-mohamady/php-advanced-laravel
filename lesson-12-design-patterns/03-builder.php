<?php
// الدرس 12 - الملف 3: Builder Pattern - الكويري بيلدر

class QueryBuilder
{
    private array $wheres = [];
    private ?string $orderBy = null;
    private ?int $limit = null;

    // كل method بترجع نفس البيلدر - السلسلة بتتكمل خطوة خطوة
    public function where(string $col, mixed $val): static
    {
        $this->wheres[$col] = $val;
        return $this;
    }

    public function orderBy(string $col): static
    {
        $this->orderBy = $col;
        return $this;
    }

    public function limit(int $n): static
    {
        $this->limit = $n;
        return $this;
    }

    // البناء الفعلي بيحصل عند الاستدعاء الأخير
    public function get(): string
    {
        $sql = 'SELECT * FROM users';
        if ($this->wheres) {
            $conditions = [];
            foreach ($this->wheres as $col => $val) {
                $conditions[] = "{$col} = " . var_export($val, true);
            }
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        if ($this->orderBy) {
            $sql .= " ORDER BY {$this->orderBy}";
        }
        if ($this->limit) {
            $sql .= " LIMIT {$this->limit}";
        }
        return $sql;
    }
}

// بناء حاجة معقدة خطوة خطوة بطريقة مقروءة
echo (new QueryBuilder())
    ->where('active', 1)
    ->where('city', 'القاهرة')
    ->orderBy('name')
    ->limit(10)
    ->get(), PHP_EOL;

// في Laravel: User::where('active',1)->limit(10)->get();
// ونفس الفكرة في الراوتس والميل
// القاعدة: كلاس بياخد إعدادات كتير؟ خلي الميثودس ترجع نفس الأوبجيكت
