# CertChain — منصة التحقق من الشهادات الأكاديمية

منصة موحدة للجامعات الفلسطينية لإصدار والتحقق من الشهادات الأكاديمية على البلوكتشين.

---

## المتطلبات

- PHP >= 8.3
- Composer
- MySQL >= 8.0
- Node.js >= 18 & npm

---

## خطوات التشغيل

### 1. استنساخ المشروع

```bash
git clone https://github.com/abdallah-hasan23/CertChain.git
cd CertChain
```

### 2. تثبيت اعتمادات PHP

```bash
composer install
```

### 3. إعداد ملف البيئة

```bash
cp .env.example .env
php artisan key:generate
```

### 4. إعداد قاعدة البيانات

افتح ملف `.env` وعدّل بيانات الاتصال:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=certchain
DB_USERNAME=root
DB_PASSWORD=
```

ثم أنشئ قاعدة البيانات وشغّل الـ migrations:

```bash
php artisan migrate
```

### 5. إضافة بيانات تجريبية (اختياري)

```bash
php artisan db:seed
```

سيُنشئ هذا مستخدماً تجريبياً:
- **البريد:** `test@example.com`
- **كلمة المرور:** `password`
- **الدور:** `admin`

### 6. تشغيل الخادم

```bash
php artisan serve
```

افتح المتصفح على: [http://localhost:8000](http://localhost:8000)

---

## تشغيل سريع (أمر واحد)

```bash
git clone https://github.com/abdallah-hasan23/CertChain.git cd CertChain && composer install && cp .env.example .env && php artisan key:generate && php artisan migrate --seed && php artisan serve
```

---

## الصفحات المتاحة

| الصفحة | الرابط |
|--------|--------|
| الرئيسية | `/` |
| تسجيل الدخول | `/login` |
| إنشاء حساب | `/register` |
| لوحة التحكم | `/dashboard` |
| تسجيل الخروج | `/logout` |

---

## ملاحظات للمطورين

- يستخدم المشروع **جلسات قاعدة البيانات** (`SESSION_DRIVER=database`) — تأكد من تشغيل الـ migrations قبل الاستخدام.
- ملف `.env` لا يُرفع على GitHub — يجب إنشاؤه من `.env.example` في كل بيئة.
