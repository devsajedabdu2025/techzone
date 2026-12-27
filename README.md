# TechZone

متجر إلكتروني تجريبي للأجهزة التقنية، مبني بإطار Laravel 13.
الواجب العملي الأول لمساق برمجة صفحات الخادم (DWEB 1337)، الكلية الجامعية للعلوم التطبيقية.

إعداد الطالب: Sajed Abdu

المنتجات محفوظة في مصفوفة داخل `ProductController`، والمشروع لا يستخدم قاعدة بيانات.

## المتطلبات

- PHP 8.3 أو أحدث
- Composer
- اتصال بالإنترنت، لأن Bootstrap محمّل من CDN

## التشغيل بعد التنزيل من GitHub

```bash
git clone https://github.com/devsajedabdu2025/techzone.git
cd techzone
composer install
copy .env.example .env
php artisan key:generate
php artisan serve
```

في Linux و macOS استخدم `cp` بدل `copy`.

ثم افتح: http://localhost:8000

لا حاجة لتشغيل `php artisan migrate`.

## الصفحات

| الصفحة | الرابط | اسم الرابط |
|---|---|---|
| الرئيسية | `/` | `home` |
| من نحن | `/about` | `about` |
| تواصل معنا | `/contact` | `contact` |
| العروض | `/offers` | `offers` |
| قائمة المنتجات | `/products` | `products.index` |
| تفاصيل منتج | `/products/1` | `products.show` |
| لوحة الإدارة | `/admin/dashboard` | `admin.dashboard` |
| صفحة الخطأ 404 | أي رابط غير موجود | - |

المطلب الإضافي المنفّذ: مجموعة روابط للإدارة باستخدام `prefix` و `name`، فيها صفحة تعرض عدد المنتجات.

## أماكن الملفات

| الملف | وظيفته |
|---|---|
| `routes/web.php` | كل روابط الموقع |
| `app/Http/Controllers/PageController.php` | الصفحات الثابتة |
| `app/Http/Controllers/ProductController.php` | مصفوفة المنتجات والقائمة والتفاصيل ولوحة الإدارة |
| `resources/views/layouts/app.blade.php` | القالب الموحد |
| `resources/views/pages/` | الصفحات الثابتة ولوحة الإدارة |
| `resources/views/products/` | القائمة والتفاصيل |
| `resources/views/errors/404.blade.php` | صفحة الخطأ |
| `public/css/style.css` | تنسيقات الموقع |
| `public/images/` | صور المنتجات |

## عرض الروابط

```bash
php artisan route:list --except-vendor
```
