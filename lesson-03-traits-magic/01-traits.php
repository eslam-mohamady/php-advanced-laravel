<?php
// الدرس 3 - الملف 1: الـ trait - لصق كود قابل لإعادة الاستخدام

// المشكلة: شغل مشترك و classes مالهاش أب واحد
// الحل: traits = properties و methods في قالب جاهز
trait LogsActivity
{
    public function log(string $message): void
    {
        echo '[LOG] ', static::class, ": {$message}", PHP_EOL;
    }
}

trait HasTimestamps
{
    public ?string $createdAt = null;

    public function touch(): void
    {
        $this->createdAt = date('Y-m-d H:i:s');
    }
}

// أي class ياخده بكلمة use - والكلاس ياخد كام trait في نفس الوقت
class Post
{
    use LogsActivity, HasTimestamps;
}

class Order
{
    use LogsActivity;
}

// الـ trait مش class: ممنوع object منه
// new LogsActivity(); // فكّ التعليق = Error

$post = new Post();
$post->log('اتعمل بوست جديد');
$post->touch();
echo $post->createdAt, PHP_EOL;

$order = new Order();
$order->log('أوردر اتأكد');

// في Laravel: use HasFactory, SoftDeletes, Notifiable;
