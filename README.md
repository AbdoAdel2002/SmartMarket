<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="380" alt="SmartMarket">
</p>

<h1 align="center">🛒 SmartMarket — Intelligent Multi-Branch E-Commerce System</h1>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-red?logo=laravel" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2+-blue?logo=php" alt="PHP">
  <img src="https://img.shields.io/badge/Filament-3.x-orange" alt="Filament">
  <img src="https://img.shields.io/badge/PayMob-Integrated-green" alt="PayMob">
  <img src="https://img.shields.io/badge/License-MIT-brightgreen" alt="License">
</p>

---

## 📖 نظرة عامة | Overview

**SmartMarket** هو نظام تجارة إلكترونية متكامل متعدد الفروع مبني على Laravel 12، يدعم:
- لوحة تحكم Admin متقدمة (Filament)
- بوابة دفع PayMob (Online Card)
- فواتير PDF تلقائية عبر البريد الإلكتروني
- API كامل مع Sanctum
- دعم اللغتين العربية والإنجليزية

---

## 🗂️ هيكل المشروع | Architecture

```
Smart-Market-main/
├── app/
│   ├── Filament/              # Admin panel (Filament 3.x)
│   ├── Http/
│   │   ├── Controllers/       # Web & API controllers
│   │   │   ├── PaymentController.php   ← PayMob controller
│   │   │   ├── CheckoutController.php  ← Checkout flow
│   │   │   └── OrderHistoryController.php
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   │   └── Order.php          ← Order model with payment_status
│   ├── Services/
│   │   └── PaymobService.php  ← PayMob API integration
│   └── Mail/
│       └── OrderInvoiceMail.php ← Invoice email with PDF
├── resources/views/
│   ├── checkout/
│   │   ├── success.blade.php         ← Order confirmed + Pay Now button
│   │   └── payment-result.blade.php  ← Payment success/fail page
│   └── account/orders/
│       └── show.blade.php            ← Order details
├── routes/web.php             # Route definitions
├── config/services.php        # PayMob config keys
└── .env                       # Environment variables
```

---

## ✨ المميزات | Features

### 🛍️ Storefront (Web)
- [x] عرض المنتجات مع Pagination
- [x] فلترة بالفئات والبحث
- [x] سلة التسوق (Cart)
- [x] قائمة الأمنيات (Wishlist)
- [x] Checkout كامل (عنوان + طريقة الدفع)
- [x] **دفع بالبطاقة عبر PayMob** 💳
- [x] تاريخ الطلبات
- [x] كوبونات وعروض Flash Sale
- [x] إدارة عناوين متعددة

### 🔧 Admin Panel (Filament `/admin`)
- [x] Dashboard مع Analytics
- [x] إدارة المنتجات والفئات
- [x] إدارة المخزون والفروع
- [x] إدارة الطلبات
- [x] إدارة الكوبونات
- [x] استيراد/تصدير CSV
- [x] صلاحيات (Admin / Manager)

### 🔌 REST API (`/api/v1`)
- [x] Authentication (Sanctum Tokens)
- [x] Products & Categories
- [x] Cart & Orders
- [x] Rate Limiting
- [x] OpenAPI Docs (`/api/docs`)

---

## ⚙️ متطلبات التشغيل | Requirements

| الأداة | الإصدار المطلوب |
|--------|----------------|
| PHP | 8.2+ |
| Composer | 2.x |
| MySQL | 8.0+ أو MariaDB 10.4+ |
| Node.js | 18+ |
| Redis | 7.x (اختياري) |

---

## 🚀 خطوات التثبيت | Installation

### 1. نسخ المشروع وتثبيت المكتبات

```bash
# نسخ المشروع
git clone [repo-url] Smart-Market-main
cd Smart-Market-main

# تثبيت مكتبات PHP
composer install --no-interaction --optimize-autoloader

# تثبيت مكتبات Node.js
npm install
```

### 2. إعداد ملف البيئة

```bash
# نسخ ملف الإعدادات
cp .env.example .env

# توليد مفتاح التطبيق
php artisan key:generate
```

### 3. إعداد قاعدة البيانات

افتح `.env` وعدّل:

```env
APP_NAME="SmartMarket"
APP_URL=http://127.0.0.1:9001

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartmarket
DB_USERNAME=root
DB_PASSWORD=
```

ثم:

```bash
# إنشاء قاعدة البيانات والجداول
php artisan migrate

# (اختياري) تعبئة البيانات التجريبية
php artisan db:seed
```

### 4. بناء الأصول (Assets)

```bash
# وضع التطوير (مع HMR)
npm run dev

# أو بناء للإنتاج
npm run build
```

### 5. تشغيل السيرفر

```bash
php artisan serve --port=9001
```

الموقع يعمل على: **http://127.0.0.1:9001**

---

## 👤 بيانات الدخول الافتراضية | Demo Credentials

```bash
# إنشاء مستخدم Admin
php artisan tinker
>>> User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('admin123'), 'role' => 'admin'])
```

| النوع | الرابط | البريد | كلمة المرور |
|-------|--------|--------|-------------|
| Admin Panel | `/admin` | `admin@example.com` | `admin123` |
| Web Login | `/login` | ← بتاع أي مستخدم عامل | ← |

---

## 💳 إعداد PayMob | PayMob Integration Setup

### 1. إنشاء حساب PayMob

1. ادخل **[accept.paymob.com](https://accept.paymob.com)**
2. أنشئ حساب جديد
3. فعّل **Test Mode** من الـ Dashboard

### 2. الحصول على الـ Keys

من **Developers → Payment Integrations**:
- **API Key** → من Settings → Account Info
- **Integration ID** → رقم الـ Integration اللي أنشأته
- **iFrame ID** → من Developers → iFrames

### 3. إضافة الـ Keys في `.env`

```env
# PayMob
PAYMOB_API_KEY=your_api_key_here
PAYMOB_SECRET=your_secret_here
PAYMOB_HMAC_KEY=your_hmac_key_here
PAYMOB_INTEGRATION_ID=your_integration_id
PAYMOB_IFRAME_ID=your_iframe_id
```

### 4. إعداد Callback URL في PayMob Dashboard

في **Developers → Payment Integrations → [Integration] → Edit**:

| الإعداد | القيمة |
|---------|--------|
| **Redirection URL** | `http://127.0.0.1:9001/payment/callback` |
| **Notification URL (Webhook)** | `https://[ngrok-url]/payment/webhook` |

> ⚠️ **ملاحظة:** الـ Webhook يحتاج ngrok لأنه بيجي من سيرفر PayMob للـ localhost

### 5. تشغيل ngrok للـ Webhooks (اختياري)

```bash
# في Terminal منفصل
ngrok http 9001
```

استخدم الـ URL اللي بيديهولك كـ Notification URL في PayMob Dashboard.

### 6. كروت الاختبار | Test Cards

| نوع | رقم الكارت | CVV | Expiry | النتيجة |
|-----|-----------|-----|--------|---------|
| Visa (نجاح) | `4987654321098769` | `100` | أي تاريخ مستقبلي (مثلاً 12/30) | ✅ Approved |
| MasterCard | `5123456789012346` | `100` | أي تاريخ مستقبلي | ✅ Approved |
| Visa (فشل) | `4111111111111111` | `123` | أي تاريخ مستقبلي | ❌ Declined |

> **OTP:** لو ظهر → اكتب `123456`
>
> 🔗 كروت أكثر: [docs.paymob.com/docs/testing-cards](https://docs.paymob.com/docs/testing-cards)

---

## 🔄 رحلة الدفع | Payment Flow

```
المستخدم يختار "الدفع بالبطاقة" ← صفحة Checkout
        ↓
تأكيد الطلب ← صفحة checkout/success + زرار "ادفع دلوقتي"
        ↓
POST /payment/pay/{order}
        ↓
PaymentController@pay
        ↓
PaymobService::initiatePayment($order)
   ├── Step 1: authenticate()    → POST /api/auth/tokens
   ├── Step 2: createOrder()     → POST /api/ecommerce/orders
   └── Step 3: getPaymentKey()   → POST /api/acceptance/payment_keys
        ↓
redirect()->away($iframeUrl)  ← صفحة PayMob للدفع
        ↓
[المستخدم يدخل بيانات الكارت + 3DS OTP]
        ↓
GET /payment/callback?success=true&merchant_order_id=ORD-XXX
        ↓
PaymentController@callback
   ├── success=true  → Order.payment_status = 'paid' + إيميل فاتورة PDF
   └── success=false → Order لم يتغير
        ↓
صفحة checkout/payment-result (نجاح أو فشل)
```

---

## 📬 إعداد Queue (للإيميلات والفواتير)

```bash
# في Terminal منفصل — لازم يكون شغال عشان الإيميلات تتبعت
php artisan queue:work database --sleep=3 --tries=3
```

إعداد `.env` للإيميل:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your@gmail.com
MAIL_FROM_NAME="SmartMarket"
```

---

## 🧪 تشغيل الاختبارات | Testing

```bash
# كل الاختبارات
php artisan test

# اختبار محدد
php artisan test --filter=CheckoutTest
php artisan test --filter=WishlistTest

# مع تقرير التغطية
php artisan test --coverage
```

### حالات الاختبار المتوفرة:
- ✅ Authentication flow (register / login / logout)
- ✅ Multi-branch isolation
- ✅ Checkout process (COD & Card)
- ✅ Coupon system
- ✅ Invoice PDF access
- ✅ Product/Inventory/Coupon CSV imports
- ✅ Wishlist functionality

---

## 🗺️ الـ Routes الأساسية | Key Routes

| الرابط | الوصف |
|--------|--------|
| `/` | الصفحة الرئيسية |
| `/shop/products` | عرض المنتجات |
| `/cart` | سلة التسوق |
| `/checkout` | إتمام الشراء |
| `/checkout/success/{order}` | تأكيد الطلب + زرار الدفع |
| `/payment/pay/{order}` | بدء رحلة PayMob |
| `/payment/callback` | استقبال نتيجة PayMob |
| `/account/orders` | تاريخ الطلبات |
| `/account/orders/{order}` | تفاصيل طلب محدد |
| `/admin` | لوحة التحكم (Filament) |
| `/api/v1/...` | REST API endpoints |
| `/api/docs` | Swagger Documentation |

---

## 🛠️ أوامر مفيدة | Useful Commands

```bash
# مسح الـ Cache بعد أي تعديل في .env أو config
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# عرض كل الـ Routes
php artisan route:list

# عرض Routes بالاسم
php artisan route:list --name=payment
php artisan route:list --name=checkout

# إعادة تشغيل Queue
php artisan queue:restart

# الاطلاع على الـ Jobs الفاشلة
php artisan queue:failed

# إعادة محاولة الـ Jobs الفاشلة
php artisan queue:retry all
```

---

## 📦 قائمة المكتبات | Key Packages

| المكتبة | الاستخدام |
|---------|-----------|
| `laravel/framework` v12 | Framework |
| `filament/filament` v3 | Admin Panel |
| `livewire/livewire` v3 | Reactive UI |
| `laravel/sanctum` | API Authentication |
| `barryvdh/laravel-dompdf` | PDF Invoice Generation |
| `spatie/laravel-permission` | Role Management |

---

## 🔐 الأمان | Security

- ✅ Mass assignment protected via `$fillable`
- ✅ CSRF token validation
- ✅ Rate limiting على كل الـ Endpoints
- ✅ Authorization Policies لكل Resource
- ✅ PayMob HMAC Webhook signature verification
- ✅ Input validation via Form Requests
- ✅ Security Headers Middleware

---

## 🚢 الإنتاج | Production Checklist

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Redis للـ Cache والـ Session
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

### إعداد Nginx:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/smartmarket/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

---

## 📚 الوثائق | Documentation

| الملف | المحتوى |
|-------|---------|
| `docs/ERD.md` | Entity Relationship Diagram |
| `docs/API_REFERENCE.md` | Full API Documentation |
| `docs/DEPLOYMENT_GUIDE.md` | Production Deployment Guide |
| `docs/ADMIN_GUIDE.md` | Admin Panel Usage |

---

## 📄 الرخصة | License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

<p align="center">
  Built with ❤️ using <strong>Laravel 12</strong> + <strong>Filament 3.x</strong> + <strong>Livewire</strong> + <strong>PayMob</strong>
</p>