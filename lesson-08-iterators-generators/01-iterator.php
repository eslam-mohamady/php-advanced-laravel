<?php
// الدرس 8 - الملف 1: الـ Iterator - interface بخمس methods

// أي object بينفذه يتمشى عليه foreach
class Countdown implements Iterator
{
    private int $position = 0;

    public function __construct(private int $start) {}

    public function current(): mixed   // العنصر الحالي
    {
        return $this->start - $this->position;
    }

    public function key(): mixed
    {
        return $this->position;
    }

    public function next(): void
    {
        $this->position++;
    }

    public function rewind(): void
    {
        $this->position = 0;
    }

    public function valid(): bool      // لسه في عناصر؟
    {
        return $this->current() > 0;
    }
}

// الكود المستخدم مش شايف فرق عن array
foreach (new Countdown(3) as $key => $value) {
    echo "{$key} => {$value}", PHP_EOL;
}
