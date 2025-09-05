
# AboodProg

منصة تعليمية وخدماتية متكاملة مبنية باستخدام Laravel.
توفر كورسات، مشاريع، مقالات، وخدمات برمجية مع لوحة تحكم متقدمة وواجهات متجاوبة.

## المتطلبات
- PHP 8.1+
- Composer
- Node.js & npm
- MySQL

## خطوات التشغيل
1. استنسخ المشروع:
   ```bash
   git clone https://github.com/your-username/aboodprog.git
   cd aboodprog
   ```
2. ثبت الاعتمادات:
   ```bash
   composer install
   npm install
   ```
3. انسخ ملف البيئة:
   ```bash
   cp .env.example .env
   ```
4. عدّل إعدادات قاعدة البيانات والبريد في `.env`.
5. أنشئ قاعدة البيانات ثم:
   ```bash
   php artisan migrate --seed
   ```
6. شغّل السيرفر:
   ```bash
   php artisan serve
   npm run dev
   ```

## لوحة التحكم
- الدخول: `/admin`
- يجب تسجيل الدخول للوصول للوحة التحكم.

## الرخصة
المشروع مفتوح المصدر برخصة MIT.
