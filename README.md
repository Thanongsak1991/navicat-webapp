# Database Browser (Web App แบบ Navicat)

เว็บแอปจัดการฐานข้อมูล MySQL สร้างด้วย Laravel (เวอร์ชันล่าสุด) ใช้สำหรับเชื่อมต่อ MySQL ดูฐานข้อมูล/ตาราง และรัน SQL

## ความต้องการ

- PHP 8.2+
- Composer
- MySQL (สำหรับเชื่อมต่อเป็นเป้าหมาย)
- Extension PHP: `pdo_mysql`

## การติดตั้ง

```bash
composer install
cp .env.example .env
php artisan key:generate
```

โปรเจกต์ใช้ SQLite เป็น default สำหรับ session/cache ของ Laravel เอง (ไม่เกี่ยวกับ MySQL ที่คุณจะเชื่อมต่อ)

## การรัน

```bash
php artisan serve
```

เปิดเบราว์เซอร์ที่ `http://127.0.0.1:8000`

## ฟีเจอร์

1. **เชื่อมต่อ MySQL** – ใส่ Host, Port, Username, Password (และ optionally Database) แล้วกดเชื่อมต่อ
2. **รายการฐานข้อมูล** – หลังเชื่อมต่อจะเห็นรายการฐานข้อมูล (ยกเว้น information_schema, performance_schema, sys)
3. **รายการตาราง** – คลิกที่ฐานข้อมูลเพื่อดูตารางทั้งหมด
4. **โครงสร้างและข้อมูลตาราง** – คลิกที่ตารางเพื่อดู columns และข้อมูล 100 แถวแรก
5. **SQL Query** – เลือกฐานข้อมูล แล้วพิมพ์ SQL แล้วกดรัน (รองรับทั้ง SELECT และคำสั่งอื่น เช่น INSERT/UPDATE/DELETE)

## โครงสร้างหลัก

- `app/Services/DatabaseConnectionService.php` – จัดการการเชื่อมต่อ MySQL แบบไดนามิก (เก็บใน session)
- `app/Http/Controllers/DatabaseBrowserController.php` – ควบคุมหน้าต่างๆ
- `resources/views/database/` – หน้าเชื่อมต่อ, รายการ DB, ตาราง, SQL
- `resources/views/layouts/app.blade.php` – layout หลัก

## หมายเหตุด้านความปลอดภัย

- ใช้เฉพาะในเครือข่ายที่เชื่อถือได้ หรือหลังมีระบบ Login
- ข้อมูลการเชื่อมต่อ (host, user, password) เก็บใน session ของเซิร์ฟเวอร์ ไม่ควรเปิดแอปนี้ให้บุคคลภายนอกเข้าถึงโดยไม่มีการยืนยันตัวตน
