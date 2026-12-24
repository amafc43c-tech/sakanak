سكنك — تشغيل المشروع على XAMPP
=====================================
مشروع Laravel 12 + MySQL. مجلد vendor موجود جوه، فمش محتاج تعمل composer install.
كل حاجة محلية: الـ CSS والخطوط والصور — الموقع شغال حتى من غير إنترنت.

الخطوات
1) فك الضغط وحط فولدر laravel-exam جوه: C:\xampp\htdocs
2) افتح XAMPP وشغّل Apache و MySQL (Start للاتنين)
3) اعمل قاعدة بيانات اسمها sakanak:
   افتح http://localhost/phpmyadmin ← New / جديد ← اكتب sakanak ← Create
4) افتح CMD في فولدر المشروع:
   cd C:\xampp\htdocs\laravel-exam
   php artisan migrate --seed
5) شغّل المشروع:
   php artisan serve
   وافتح http://127.0.0.1:8000

أول صفحة هتلاقيها هي صفحة الهبوط الجديدة (سكنك)، ومنها زرار
"ابدأ دلوقتي" اللي بيوديك على إنشاء حساب، وزرار "تسجيل الدخول".

لو كلمة php مش معروفة في CMD، استخدم المسار الكامل:
   C:\xampp\php\php.exe artisan migrate --seed
   C:\xampp\php\php.exe artisan serve

حسابات جاهزة (الباسورد للكل: 12345)
- أدمن: admin@sakanak.test
- طالب: student@sakanak.test
- صاحب شقة: owner.mohamed@sakanak.test

ملاحظات مهمة
- لازم PHP 8.2 أو أحدث (المشروع Laravel 12). لو XAMPP قديم، نزّل نسخة PHP أحدث.
- لو MySQL عندك عليه باسورد، افتح ملف .env وغيّر DB_PASSWORD.
- الإيميل مضبوط على log، يعني أي رسالة بتتسجل في: storage\logs\laravel.log
- غيّر باسوردات الحسابات التجريبية قبل أي استخدام حقيقي أو نشر على استضافة.
- فولدر vendor حجمه كبير (حوالي 43 ميجا) — لو هترفع المشروع على استضافة، ارفعه من غير vendor واعمل composer install على السيرفر.
- المشروع بيشتغل على SQLite كمان لو حبيت (غيّر DB_CONNECTION=sqlite في .env).
