# الكابستون - نسخة Laravel الحقيقية

نفس تطبيق `capstone-php` بالظبط، بس على Laravel: كل مفهوم بنيناه بإيدينا
هنا ليه مقابل جاهز في الفريمورك.

## المقابلات واحد لواحد

| نسختنا اليدوية | Laravel |
|---|---|
| `Container::bind/make/singleton` | `$this->app->bind()` و `app()->make()` |
| autowiring بالـ Reflection | constructor injection جاهز |
| `EventDispatcher` | `Event::listen` و `OrderPlaced::dispatch` |
| `Pipeline` + closures | `Middleware` classes |
| `Config` بـ dot notation | `config('services.stripe.key')` |

## التركيب على مشروع Laravel جديد

```bash
composer create-project laravel/laravel capstone
cd capstone
# انسخ فولدرات app/ و routes/ من هنا جوا المشروع
# ضيف مقطع stripe من config-services-snippet.php جوا config/services.php
php artisan serve
```

## التجربة

```bash
curl -X POST http://localhost:8000/api/orders \
  -H "Authorization: Bearer token-123"
# => {"result":"شحن 250 جنيه عبر Stripe (مفتاح: sk_test_123)"}

curl -X POST http://localhost:8000/api/orders
# => 403 {"error":"ممنوع - سجّل دخول الأول"}
```

الـ listener `SendOrderConfirmation` بيكتب في `storage/logs/laravel.log`.
