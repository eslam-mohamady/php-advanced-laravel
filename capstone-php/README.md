# الكابستون: mini framework بـ PHP خالص

الفكرة: نبني قلب فريمورك صغير بإيدينا، بنفس المفاهيم اللي اتعلمناها في الكورس:

| المكوّن | الدرس اللي جاي منه |
|---|---|
| `Container` (autowiring) | درس 6 (Reflection + LSB) ودرس 12 (Singleton/Factory) |
| `EventDispatcher` | درس 12 (Observer) ودرس 4 (Closures) |
| `Pipeline` (middleware) | درس 12 ودرس 4 |
| `Config` (ArrayAccess + dot notation) | درس 1 ودرس 9 |

## التشغيل

```bash
php app.php
```

هتشوف: طلب HTTP بيعدي على طبقات middleware، الكنترولر بيتحل من الكونتينر
بكل dependencies بتاعته بالـ Reflection، وحدث `order.placed` بيتبعت
للمستمعين بعد نجاح الدفع.

## اللي بعد كده

شوف فولدر `capstone-laravel`: نفس التطبيق بالظبط بس على Laravel الحقيقي -
هتلاقي كل مفهوم من دول ليه مقابل جاهز في الفريمورك.
