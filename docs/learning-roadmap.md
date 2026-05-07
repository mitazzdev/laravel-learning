# Laravel Learning Roadmap: Client Project Tracker

เป้าหมายของ repo นี้คือเรียน Laravel ผ่านโปรเจกต์จริง จนสามารถใช้เป็น portfolio สำหรับสมัครงาน Laravel Developer ระดับเริ่มต้นได้

## บทที่ 1: Route -> Controller -> View

ไฟล์สำคัญ:

- `routes/web.php` กำหนด URL และบอก Laravel ว่า request นี้ให้ไปที่ไหน
- `app/Http/Controllers/HomeController.php` เตรียมข้อมูลก่อนส่งไปแสดงผล
- `resources/views/home.blade.php` แสดง HTML ด้วย Blade template

สิ่งที่ควรลองแก้เอง:

1. เปลี่ยนค่า `$title` ใน `HomeController`
2. เพิ่มหัวข้อใหม่ใน array `$topics`
3. เปลี่ยนข้อความใน `home.blade.php`
4. เปิดหน้าเว็บใหม่ แล้วดูว่าการเปลี่ยนแปลงไหลจาก controller ไป view อย่างไร

## บทที่ 2: Portfolio Project

โปรเจกต์หลักคือ `Client Project Tracker` สำหรับติดตามงานเว็บแอปของลูกค้า ตั้งแต่ข้อมูลลูกค้า deadline สถานะ ความสำคัญ progress และรายละเอียดงาน

ไฟล์สำคัญ:

- `app/Models/ClientProject.php` เก็บ fillable fields, casts, และ option lists
- `database/migrations/*_create_client_projects_table.php` ออกแบบตาราง SQL
- `app/Http/Controllers/ClientProjectController.php` จัดการ CRUD ฝั่งเว็บ
- `app/Http/Controllers/Api/ClientProjectController.php` ส่งข้อมูล REST JSON
- `app/Http/Requests/StoreClientProjectRequest.php` และ `UpdateClientProjectRequest.php` ตรวจ validation
- `resources/views/client-projects/*.blade.php` แสดงหน้ารายการ ฟอร์ม และรายละเอียด
- `tests/Feature/ClientProjectTest.php` และ `ClientProjectApiTest.php` ตรวจ flow สำคัญ

สิ่งที่โปรเจกต์นี้โชว์กับผู้สมัครงาน:

1. MVC architecture ผ่าน route, controller, model, และ Blade
2. Database design ผ่าน migration, factory, และ seeder
3. Form validation และ error handling
4. REST API สำหรับส่ง JSON
5. Feature tests สำหรับ CRUD และ API

คำสั่งที่ใช้บ่อย:

```bash
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

หลังเปิด server แล้วเข้าหน้า `/client-projects`
