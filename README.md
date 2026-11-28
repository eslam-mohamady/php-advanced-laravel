# كورس PHP المتقدم مع Laravel: الكود الكامل

## إيه الصفحة دي أصلاً؟

دي صفحة "ريبو" (مستودع كود) على موقع GitHub. GitHub موقع بيرفع عليه المبرمجين الأكواد بتاعتهم عشان تفضل محفوظة ومتاحة من أي مكان ومن أي جهاز، وتقدر ترجعلها في أي وقت. الريبو ده فيه كل أمثلة كورس PHP المتقدم: فولدر لكل درس، جواه ملفات PHP جاهزة للتشغيل، وكل ملف متشرح بالعربي في تعليقاته، وكل درس فيه README صغير بيشرح ملفاته.

مش محتاج تعمل حساب على GitHub ولا تعرف أي حاجة عن Git عشان تستخدم الصفحة دي.

## الكورس ده عن إيه؟

ده كورس PHP متقدم: بيبدأ من الـ OOP ويوصل للحاجات اللي بتفرق فعلاً في شغل Laravel، وكل حاجة بتتشرح بكود بيشتغل على طول من الترمينال.

| الدرس | الموضوع | المكان |
|---|---|---|
| ١ | أساس OOP متعمّق: classes و visibility و static و وراثة | `lesson-01-oop-basics/` |
| ٢ | تعميق الوراثة: abstract و interfaces و contracts | `lesson-02-inheritance-contracts/` |
| ٣ | Traits و Magic Methods وسر قراءة بيانات الـ Model | `lesson-03-traits-magic/` |
| ٤ | Closures و arrow functions و first class callables | `lesson-04-closures-callables/` |
| ٥ | مميزات PHP 8.x: promotion و match و enums و readonly | `lesson-05-php8-features/` |
| ٦ | Static و LSB و Reflection والـ Container | `lesson-06-static-lsb-reflection/` |
| ٧ | Exceptions زي المحترفين: custom و report/render | `lesson-07-exceptions/` |
| ٨ | Iterators و Generators و LazyCollection | `lesson-08-iterators-generators/` |
| ٩ | SPL: stacks و queues و heaps و iterators جاهزة | `lesson-09-spl/` |
| ١٠ | Composer و autoloading: PSR-4 و classmap | `lesson-10-composer-autoloading/` |
| ١١ | الأداء: OPcache و preloading | `lesson-11-performance/` |
| ١٢ | Design Patterns في Laravel | `lesson-12-design-patterns/` |

وفي الآخر كابستون (مشروع نهائي) بنسختين: نسخة PHP خالص ونسخة Laravel حقيقية.

## إزاي تنزّل الأكواد على جهازك؟

### الطريقة الأسهل (من غير أي برامج): Download ZIP

1. فوق في الصفحة دي هتلاقي زرار أخضر مكتوب عليه **Code**. اضغط عليه.
2. من القايمة اللي هتظهر اختار **Download ZIP**.
3. هيتنزّل ملف مضغوط فيه كل الأكواد. فك الضغط عنه (كليك يمين ثم Extract All على ويندوز، أو دبل كليك على ماك).
4. هتلاقي فولدر اسمه `php-advanced-laravel-main`، جواه كل الدروس.

### لو انت عارف Git (اختياري مش مطلوب):

```
git clone https://github.com/eslam-mohamady/php-advanced-laravel.git
```

## البرامج اللي محتاجها قبل ما تشغّل أي حاجة

محتاج **PHP 8.3 أو أحدث**. مش محتاج Laravel ولا Composer ولا داتابيز عشان تشغّل الدروس (Composer مطلوب في الدرس ١٠ لو حبيت تجرب أوامره، وكابستون Laravel بس).

### على ويندوز

1. ادخل على https://windows.php.net/download
2. نزّل **PHP 8.3** أو أحدث، واختار **Thread Safe** و **x64** (ملف ZIP، مش exe).
3. فك ضغط الملف في مكان ثابت، مثلًا `C:\php` (جواه هتلاقي `php.exe` على طول).
4. ضيف الفولدر للـ PATH:
   - من قايمة Start اكتب `environment` واختار **Edit the system environment variables**.
   - اضغط **Environment Variables**.
   - تحت **System variables** اختار `Path` واضغط **Edit**، وبعدين **New** واكتب `C:\php`، وOK في كل النوافذ.
5. اقفل أي نافذة PowerShell أو CMD مفتوحة وافتح واحدة جديدة، واكتب:
   ```
   php -v
   ```
   لو ظهر رقم نسخة زي `PHP 8.3.x` يبقى تمام.
6. **خطوة مهمة:** في فولدر `C:\php` هتلاقي `php.ini-development`. اعمل منه نسخة اسمها `php.ini` في نفس المكان. افتح `php.ini`، دوّر على السطر:
   ```
   ;extension=mbstring
   ```
   وشيل الـ `;` من أوله، واحفظ. من غير الخطوة دي هتلاقي أخطاء زي `Call to undefined function mb_strtoupper()`.

### على ماك

1. ثبّت Homebrew لو مش متثبت (من https://brew.sh، فيه أمر واحد بتنسخه وتلصقه في Terminal).
2. من Terminal:
   ```
   brew install php
   ```
3. اتأكد: `php -v`

### على لينكس (Ubuntu) أو ويندوز لو اخترت WSL

```
sudo apt update
sudo apt install -y php-cli php-mbstring
php -v
```

### تأكد إن دعم النصوص شغّال

```
php -m
```

لازم تلاقي في القايمة `mbstring`. لو مش موجودة: على Ubuntu `sudo apt install -y php-mbstring`، وعلى ويندوز رجّع للخطوة ٦ فوق.

## إزاي تشغّل أي مثال خطوة بخطوة

### ١. افتح الترمينال وادخل على فولدر الأكواد

```
cd php-advanced-laravel-main
```

(لو نزّلت بـ clone، الفولدر اسمه `php-advanced-laravel`.)

### ٢. شغّل الملف

```
php lesson-01-oop-basics/01-class-object.php
```

`php` هو البرنامج، واللي بعده مسار الملف. غيّر المسار حسب الدرس والملف اللي بتذاكره.

### ٣. اقرا الناتج

كل ملف بيطبع نتيجته في الترمينال على طول، لأن كل مثال فيه قسم تجربة في آخره. وفي تعليقات الملف تلاقي شرح كل سطر.

### ٤. جرّب تعدّل

افتح الملف في أي محرر نصوص (Notepad على ويندوز، TextEdit على ماك، أو VS Code)، غيّر قيمة، احفظ، وشغّل تاني. ده أسرع طريق تفهم بيه.

### ٥. اقرا README كل درس

كل فولدر فيه `README.md` صغير فيه ليستة ملفاته وسطر شرح لكل ملف. ابدأ بيه قبل ما تفتح الملفات.

## في ملفات فيها أخطاء مقصودة (مش عطل)

بعض الأمثلة بتبيّن الأخطاء الشائعة، فالسطر اللي بيرمي الخطأ متعلّق بـ `//` عشان الملف يشتغل عادي. لو عايز تشوف الخطأ بنفسك: شيل الـ `//` من أول السطر وشغّل الملف، هتشوف رسالة PHP الحقيقية، وبعدين رجّع التعليق.

نفس الكلام على `lesson-11-performance/01-opcache-status.php`: لو OPcache مش متثبت عندك، الملف بيقولك كده بدل ما يقع.

## الكابستون (المشروع النهائي)

### النسخة الأولى: PHP خالص (mini framework)

```
cd capstone-php
php app.php
```

هتشوف طلب HTTP بيعدّي على طبقات middleware، والكنترولر بيتحل من الكونتينر بكل اللي محتاجه بالـ Reflection، وحدث `order.placed` بيتبعت للمستمعين بعد نجاح الدفع. الشرح في `capstone-php/README.md`.

### النسخة التانية: Laravel حقيقي (اختيارية)

نفس التطبيق بالظبط، بس على Laravel: كل حاجة بنيناها بإيدينا في النسخة الأولى ليها مقابل جاهز في الفريمورك. محتاجة Composer وإنترنت أول مرة:

```
composer create-project laravel/laravel capstone
cd capstone
```

وبعدين تنسخ فولدرات `app/` و `routes/` من `capstone-laravel` فوق المشروع، وتضيف مقطع `stripe` من `config-services-snippet.php` جوا `config/services.php`، وتشغّل:

```
php artisan serve
```

الخطوات كلها والـ curl للتجربة في `capstone-laravel/README.md`.

## لو ظهرلك خطأ

| الرسالة | معناها | الحل |
|---|---|---|
| `'php' is not recognized` أو `php: command not found` | PHP مش متثبت أو مش في الـ PATH | رجّع لخطوات التثبيت، واقفل الترمينال وافتحه من جديد |
| `Call to undefined function mb_strtoupper()` | دعم mbstring مش متفعّل | شوف قسم "تأكد إن دعم النصوص شغّال" |
| `Parse error: syntax error` | غالبًا من تعديلك انت | راجع آخر سطر عدّلت فيه |
| `Fatal error: Uncaught Error` | المثال بيرمي خطأ مقصود أو سطر مش متعلّق صح | شوف قسم "في ملفات فيها أخطاء مقصودة" |
| `composer: command not found` | Composer مش متثبت | الدرس ١٠ وكابستون Laravel بس هما اللي محتاجينه، ونزّله من https://getcomposer.org/download |
| الملف شغّال ومفيش ناتج | بعض ملفات `src/` مجرد كلاسات، مفيش حاجة تطبع | شغّل الملف اللي في الفولدر الرئيسي للدرس |
| حروف عربية غريبة في الترمينال | مشكلة خط في الترمينال مش في الكود | جرّب `chcp 65001` في PowerShell، أو استخدم Windows Terminal |

## ملاحظات مهمة

- **كل ملف مستقل:** تقدر تشغّل أي ملف في أي ترتيب، مفيش ملف بيعتمد على التاني غير ملفات `lesson-10` (اللي بتشرح الـ autoloading بنفسها) و`capstone-php`.
- **الكود مكتوب لـ PHP 8.3+:** فيه enums و readonly classes و first class callables، ودي حاجات مش موجودة في PHP 7.
- **مفيش داتابيز ولا سيرفر:** كل الأمثلة بتشتغل من الترمينال مباشرة.
- **الملفات دي للتعلم:** خدها، عدّل فيها، اكسرها، وصلّحها.

بالتوفيق في الكورس!
