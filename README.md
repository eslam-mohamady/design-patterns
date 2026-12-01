# كورس Design Patterns مع Laravel — مشروع "تذكرة" (Tazkara)

## إيه الصفحة دي أصلاً؟

دي صفحة "ريبو" (مستودع كود) على موقع GitHub. GitHub موقع بيرفع عليه المبرمجين الأكواد بتاعتهم عشان تفضل محفوظة ومتاحة من أي مكان ومن أي جهاز. مش محتاج حساب ولا تعرف Git عشان تستخدمها.

## إزاي تنزّل الأكواد؟

1. فوق في الصفحة اضغط الزرار الأخضر **Code**.
2. اختار **Download ZIP** وفك الضغط (على ويندوز: كليك يمين ثم Extract All).
3. (اختياري لو بتعرف Git): `git clone <لينك الريبو>`

فيديوهات الكورس والـ PDFs على Google Drive، وهنا الكود بس. مفيش مفاتيح أو أسرار في الريبو: كل مشروع فيه `.env.example` تحط فيه قيمك.

## المشروع
تطبيق Laravel 12 لحجز تذاكر فعاليات، بنيناه على 14 جزء، كل جزء بيضيف نمط تصميم (Design Pattern) على كود حقيقي بدل أمثلة مجرّدة.

| الجزء | النمط | أهم الملفات |
|---|---|---|
| 1 | ليه الأنماط + الكنترولر المتلخبط | `app/Legacy/MessyOrderController.php` |
| 2 | Strategy: قواعد الخصم | `app/Pricing/`, `tests/Unit/DiscountTest.php` |
| 3 | Factory: وسائل الدفع | `app/Payments/`, `stages/part-03` |
| 4 | Builder: بناء الطلب | `app/Orders/OrderBuilder.php` |
| 5 | Singleton وService Container | `stages/part-05`, `tests/Feature/ContainerTest.php` |
| 6 | Repository والـ Transactions | `app/Orders/*Repository.php` |
| 7 | Adapter: لف مزوّد دفع | `app/Payments/CardGatewayAdapter.php` |
| 8 | Decorator: إعادة المحاولة واللوج | `app/Payments/LoggingGateway.php` |
| 9 | Facade وProxy | `app/Facades/Tickets.php`, `tests/Unit/CachingQrProviderTest.php` |
| 10 | Observer والأحداث | `app/Events/`, `app/Listeners/` |
| 11 | Command وChain وPipeline | `app/Orders/PlaceOrderAction.php`, `app/Orders/Validation/` |
| 12 | State | `app/Orders/State/` |
| 13 | Template Method وValue Object وDTO | `app/Reports/`, `app/Domain/Money.php` |
| 14 | الأخطاء الشائعة والمراجعة | الكنترولر النهائي `OrderController` |

`stages/` فيها لقطات مبسطة لبعض الأجزاء (3 و4 و5) تشتغل لوحدها.

## التشغيل
المتطلبات: PHP 8.3 أو أحدث وComposer.
```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan test
```
النتيجة المتوقعة: 65 اختبار ناجح، واتنين متخطّيين (اختبارات live محتاجة مفتاح مزوّد دفع).

## حدود مهمة (اقرأها)
- الدفع **محاكاة**: مفيش دفع حقيقي. اختبار الـ live بيتخطى من غير مفتاح مزوّد الدفع.
- `PlaceOrderAction` كلاس use-case مش Command كامل (مفيش undo ولا queue).
- مفيش Mediator في المشروع. الـ State بسيط (انتقالات بس). `OrderDraft` مش immutable بالكامل. `Money` بعملة واحدة وبيقرّب لتحت.
- مفيش Unit of Work رسمي. الـ queue وOctane ما اتجربوش.
