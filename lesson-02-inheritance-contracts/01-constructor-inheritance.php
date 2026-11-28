<?php
// الدرس 2 - الملف 1: وراثة الـ constructor

class BaseCommand
{
    protected string $appName;

    public function __construct()
    {
        // الأب بيجهّز حاجات أساسية
        $this->appName = 'MyApp';
    }
}

class BackupCommand extends BaseCommand
{
    private string $disk;

    public function __construct(string $disk)
    {
        // عملت constructor في الابن؟ نادي بتاع أبوك الأول
        // نسيت parent::__construct؟ حاجات هتبوظ من غير error واضح
        parent::__construct();
        $this->disk = $disk;
    }

    public function run(): void
    {
        echo "{$this->appName} بيعمل backup على {$this->disk}", PHP_EOL;
    }
}

(new BackupCommand('s3'))->run();

// في Laravel: الـ Command و الـ TestCase بيعتمدوا على constructor الأب
