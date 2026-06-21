# نظام إدارة علاقات العملاء مع تتبع المبيعات
==========================

## Overview & Project Purpose

نظام إدارة علاقات العملاء مع تتبع المبيعات هو تطبيق مفتوح المصدر يهدف إلى تسهيل إدارة علاقات العملاء وتتبع المبيعات في الشركات. يتيح هذا النظام للموظفين إدارة علاقات العملاء بشكل فعال وتحليل البيانات لتحسين عمليات المبيعات.

## Project Structure Mapping

* `docker/`: مجلد يحتوي على ملفات docker-compose و Dockerfile.
* `src/`: مجلد يحتوي على الكود المصدر للنظام.
 * `app/`: مجلد يحتوي على الكود المصدر للứngة.
 * `database/`: مجلد يحتوي على الكود المصدر للقاعدة البيانات.
* `tests/`: مجلد يحتوي على الكود المصدر للاختبارات.

## Step-by-Step Instructions for Running the Environment

1. **تثبيت الحاجيات**:
bash
docker-compose up -d

2. **تشغيل النظام**:
bash
docker-compose exec app python manage.py migrate
docker-compose exec app python manage.py runserver 0.0.0.0:8000

3. **توجيه المتصفح**:
bash
http://localhost:8000

## Modules, Tables, and Roles

### Modules

* **علاقات العملاء**:
 + `Customer`: يحتوي على معلومات عن العملاء.
 + `Contact`: يحتوي على معلومات عن اتصال العملاء.
* **تتبع المبيعات**:
 + `Sale`: يحتوي على معلومات عن المبيعات.
 + `Order`: يحتوي على معلومات عن الطلبات.
* **تسجيل الدخول**:
 + `User`: يحتوي على معلومات عن المستخدمين.

### Tables

* `customer`
* `contact`
* `sale`
* `order`
* `user`

### Roles

* **مدير النظام**:
 + يمكنه إدارة علاقات العملاء وتتبع المبيعات.
* **موظف مبيعات**:
 + يمكنه إدارة علاقات العملاء وتتبع المبيعات.
* **مستخدم**:
 + يمكنه تسجيل الدخول إلى النظام.

## Contact Developer Details

* **اسم المطور**:
Ahmed Ali
* **البريد الإلكتروني**:
ahmed.ali@example.com
* **رقم الهاتف**:
+20123456789
* **الموقع**:
https://example.com

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
