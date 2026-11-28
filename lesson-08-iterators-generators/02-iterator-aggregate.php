<?php
// الدرس 8 - الملف 2: IteratorAggregate - method واحدة بدل خمسة

class Cart implements IteratorAggregate
{
    private array $items = [];

    public function add(string $item): void
    {
        $this->items[] = $item;
    }

    // getIterator بس - والفصل الداخلي يفضل مخفي
    public function getIterator(): Iterator
    {
        return new ArrayIterator($this->items);
    }
}

$cart = new Cart();
$cart->add('كيبورد');
$cart->add('ماوس');

foreach ($cart as $item) {
    echo $item, PHP_EOL;
}
