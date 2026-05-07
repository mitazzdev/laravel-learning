<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $topics = [
            'Routing: รับ request แล้วเลือกว่าจะให้ใครจัดการ',
            'Controller: เตรียมข้อมูลและตัดสินใจว่าจะส่ง view ไหน',
            'Blade View: แสดงผล HTML ให้ผู้ใช้เห็น',
            'CRUD: เพิ่ม อ่าน แก้ไข และลบข้อมูลผ่าน Laravel',
            'API: ส่งข้อมูล JSON ให้ระบบอื่นใช้งานต่อ',
            'Testing: ตรวจสอบ flow สำคัญก่อนส่งงาน',
        ];

        return view('home', [
            'title' => 'Laravel Portfolio Lab',
            'topics' => $topics,
        ]);
    }
}
