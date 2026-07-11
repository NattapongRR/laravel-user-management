# ระบบจัดการข้อมูลผู้ใช้งาน (User Management System) — PHP Laravel 8 + PostgreSQL

ระบบเว็บแอปพลิเคชันสำหรับจัดการข้อมูลผู้ใช้งาน พัฒนาด้วย **PHP Laravel 8 Framework** และฐานข้อมูล **PostgreSQL** มาพร้อมดีไซน์แบบพรีเมียม (Modern Card & Glassmorphism) และฟังก์ชันระบบล็อกอินที่ปลอดภัยตามมาตรฐาน Laravel

---

## คุณสมบัติเด่นของระบบ (System Features)

1. **หน้าล็อกอิน (/login):** ฟอร์มที่ออกแบบตามหลักสากล รองรับ Autofill และตรวจสอบสิทธิ์การเข้าถึงหน้าเพจอื่นๆ ด้วย Auth Middleware
2. **หน้าหลัก (Dashboard):** แสดงจำนวนผู้ใช้งานทั้งหมดในระบบ และปุ่มนำทางด่วน
3. **หน้าจัดการผู้ใช้งาน (/users) [CRUD]:**
   - **แสดงรายการ (Read):** ตารางผู้ใช้งาน พร้อมคอลัมน์ ชื่อ, อีเมล, วันที่สร้างระบบ และการแบ่งหน้า (Pagination)
   - **เพิ่มผู้ใช้งาน (Create):** ฟอร์มกรอกข้อมูลและบันทึกผู้ใช้ใหม่ พร้อมระบบยืนยันรหัสผ่านและตรวจสอบความซ้ำซ้อนของอีเมล
   - **แก้ไขผู้ใช้งาน (Update):** แก้ไขข้อมูลของผู้ใช้ และเลือกที่จะเปลี่ยนรหัสผ่านหรือไม่เปลี่ยนก็ได้
   - **ลบผู้ใช้งาน (Delete):** ลบข้อมูล พร้อมระบบป้องกันตนเอง (ห้ามผู้ที่ล็อกอินอยู่ลบบัญชีตัวเอง)
4. **หน้าแก้ไขโปรไฟล์ส่วนตัว (/profile/edit):** ให้ผู้ใช้ปัจจุบันแก้ไข ชื่อ, อีเมล และรหัสผ่านของตนเองได้

---

## ความต้องการของระบบ (Prerequisites)

- **PHP** >= 7.3 (รองรับถึง PHP 8.2)
- **Composer**
- **PostgreSQL Server** (ทำงานอยู่บนเครื่อง)

---

## ขั้นตอนการติดตั้งและรันโปรเจกต์ (Installation & Setup)

### 1. ติดตั้ง Dependencies
เปิด Terminal ในโฟลเดอร์โปรเจกต์และรันคำสั่ง:
```bash
composer install
```

### 2. ตั้งค่าไฟล์สภาพแวดล้อม (Environment Configuration)
คัดลอกไฟล์ `.env.example` เป็น `.env`:
```bash
cp .env.example .env
```
เปิดไฟล์ `.env` และตั้งค่าการเชื่อมต่อฐานข้อมูล PostgreSQL ให้ถูกต้อง ตัวอย่างเช่น:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel_users
DB_USERNAME=postgres
DB_PASSWORD=your_postgres_password
```
*(โปรดสร้างฐานข้อมูลชื่อ `laravel_users` ใน PostgreSQL ก่อนทำการ Migration)*

### 3. สร้างตารางและบันทึกข้อมูลผู้ใช้งานเริ่มต้น (Migrations & Seeding)
รันคำสั่งต่อไปนี้เพื่อรัน Migration ตารางต่างๆ และบันทึกบัญชีแอดมินเริ่มต้น:
```bash
php artisan migrate --seed
```

### 4. รันเซิร์ฟเวอร์จำลอง (Local Development Server)
เริ่มต้นจำลองเซิร์ฟเวอร์ด้วยคำสั่ง:
```bash
php artisan serve
```
เมื่อคำสั่งทำงานสำเร็จ ให้เปิดเบราว์เซอร์ไปที่: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## บัญชีสำหรับเข้าสู่ระบบทดสอบ (Default Credentials)

- **อีเมล (Email):** `admin@example.com`
- **รหัสผ่าน (Password):** `password123`

---

# User Management System (English Version)

A clean and premium User Management Web Application built with **PHP Laravel 8** and **PostgreSQL**.

## Features
- **Secure Authentication (/login):** Prevents guests from accessing protected views.
- **Dashboard (/dashboard):** Displays general metrics and navigation shortcuts.
- **User CRUD (/users):** Create, Read (with pagination), Update, and Delete users with safety checks.
- **Profile Edit (/profile/edit):** Allows authenticated users to change their own name, email, or password.

## Setup Instructions

1. **Install Dependencies:** `composer install`
2. **Configure Environment:** Copy `.env.example` to `.env` and set up PostgreSQL parameters.
3. **Database Migration & Seed:** Run `php artisan migrate --seed` (ensure the target database exists).
4. **Run Server:** Run `php artisan serve` and access `http://127.0.0.1:8000`.
5. **Default login account:** `admin@example.com` / `password123`
