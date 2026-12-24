# سكنك — Sakanak

منصة سكن طلبة في المنيا. الطالب يدوّر على شقة قريبة من جامعته، يشوف صور وفيديو وسعر السرير، يطلب معاينة، ويتفاوض على السعر مع صاحب الشقة من جوه المنصة قبل أي دفع. وصاحب الشقة ينشر شقته، يرد على طلبات المعاينة، ويقبل أو يرفض أو يعمل عرض مقابل. والأدمن بيراجع الشقق وأصحاب الشقق الجدد.

مشروع تخرّج — فريق **Astra** — مدرسة وي للتكنولوجيا التطبيقية، التخصص: برمجة.

- **Stack:** Laravel 12 (PHP 8.2+) + MySQL، واجهات Blade + CSS محلي (الموقع شغال من غير إنترنت).
- **الصفحة الرئيسية:** صفحة هبوط جديدة (3D) بتعرّف بالمنصة وفيها أزرار إنشاء حساب وتسجيل الدخول.

---

## الأدوار التلاتة

| الدور | يدخل على | بيعمل إيه |
|---|---|---|
| **طالب** (`student`) | `/student` | يتفرّج على الشقق المتاحة، يطلب معاينة (وبيفضل رقم صاحب الشقة مخفي لحد ما الطلب يتقبل)، يبعت عرض سعر، ويقبل أو يعمل عرض مقابل على عرض صاحب الشقة |
| **صاحب شقة** (`owner`) | `/owner` | ينشر شقة (صور + بيانات + سعر السرير للمفرد/المزدوج/التلاتي)، يغيّر حالة السراير، يوقف الشقة مؤقتاً، يرفع العقد، يرد على طلبات المعاينة، ويقبل/يرفض/يفاوض على العروض |
| **أدمن** (`admin`) | `/admin` | يوافق على حسابات أصحاب الشقق الجديدة، يراجع الشقق (نشر / رفض / إخفاء / حذف)، ويشوف العقود |

الدخول بتسجيل بالإيميل + كود 6 أرقام (OTP)، وبعدها اختيار الدور عند إنشاء الحساب. في وضع التطوير الإيميل متسجّل على `log`، يعني الكود بيظهر في `storage/logs/laravel.log`.

---

## التشغيل

المتطلبات: PHP 8.2 أو أحدث، Composer، MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
# اعمل قاعدة بيانات اسمها sakanak، وبعدين:
php artisan migrate --seed
php artisan serve
```

افتح http://127.0.0.1:8000

- على **XAMPP** فيه خطوات مفصّلة بالعربي في [`README-XAMPP-AR.txt`](README-XAMPP-AR.txt) (منها إنشاء قاعدة البيانات من phpMyAdmin واستخدام `C:\xampp\php\php.exe` لو `php` مش على الـ PATH).
- المشروع بيشتغل على SQLite كمان: غيّر `DB_CONNECTION=sqlite` في `.env` واعمل `php artisan migrate --seed`.

### حسابات تجريبية (الباسورد للكل: `12345`)

| الدور | الإيميل |
|---|---|
| أدمن | `admin@sakanak.test` |
| طالب | `student@sakanak.test` |
| صاحب شقة | `owner.mohamed@sakanak.test` |

في كمان أصحاب شقق وطلبة تانيين في الـ seeder (بعضهم لسه مستني موافقة الأدمن) عشان تجرّب سيناريوهات المراجعة والتفاوض. **غيّر الباسوردات دي قبل أي استخدام حقيقي.**

---

## هيكل المشروع

```
app/
  Http/Controllers/   AuthController · StudentController · OwnerController · AdminController
  Http/Middleware/    EnsureRole  (middleware الـ role:student|owner|admin)
  Models/             User · Apartment · ApartmentPhoto · VisitRequest · Offer · Contract · Booking
database/
  migrations/         users, cache, jobs, apartments, visit_requests, offers, contracts, bookings
  seeders/            بيانات تجريبية + صور الشقق (photos/)
resources/views/      landing · auth/login · auth/register · student · owner · admin · layouts
public/css/           landing.css (الصفحة الرئيسية) · sakanak.css (لوحة التحكم)
routes/web.php        كل مسارات الويب
```

الصور اللي بيرفعها المستخدم والعقود بتتخزن في `public/uploads` و`storage/app/private/contracts`، والاتنين مش مرفوعين على الريبو.

---

## ملاحظات

- `.env` و`vendor/` و`node_modules/` وقاعدة بيانات SQLite وملفات اللوج مش مرفوعين. بعد `git clone` اعمل `composer install` وانسخ `.env.example`.
- `APP_KEY` بيتولّد بأمر `php artisan key:generate` (مش متسجّل في الريبو).
- الإيميل في وضع التطوير على `log`. للإيميل الحقيقي غيّر `MAIL_MAILER=smtp` في `.env` وحط بيانات Gmail (App Password).
- الشقق اللي بيضيفها صاحب الشقة بتفضل "Pending Approval" لحد ما الأدمن يراجعها، والحساب الجديد كمان محتاج موافقة.
- الريبو ده خاص (private) بمشروع الفريق.
