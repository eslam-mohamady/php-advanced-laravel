# الدرس 10: Composer و Autoloading

شغّل أي ملف من الترمينال:

```bash
php اسم-الملف.php
```

## الملفات

- `01-manual-require.php` — الطريقة القديمة: require لكل ملف
- `02-spl-autoload.php` — نبني autoloader بـ spl_autoload_register و PSR-4
- `03-classmap.php` — خريطة classmap - فكرة dump-autoload -o
- `composer.json` — مفتاح autoload: PSR-4 و autoload-dev
- `src/` — كلاسات تجريبية بمعيار PSR-4
