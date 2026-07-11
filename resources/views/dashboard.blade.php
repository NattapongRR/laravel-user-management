@extends('layouts.app')

@section('title', 'แผงควบคุม (Dashboard) - UserCenter')

@section('content')
<div class="welcome-banner">
    <h1>สวัสดีครับ, {{ auth()->user()->name }}! 👋</h1>
    <p>ยินดีต้อนรับเข้าสู่ระบบจัดการข้อมูลผู้ใช้งานแบบรวมศูนย์ สำหรับแอปพลิเคชันของคุณ</p>
</div>

<div class="dashboard-grid">
    <!-- Stat Card: Users Count -->
    <div class="stat-card">
        <div class="stat-details">
            <h3>ผู้ใช้งานทั้งหมด</h3>
            <div class="value">{{ \App\Models\User::count() }} คน</div>
        </div>
        <div class="stat-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
        </div>
    </div>

    <!-- Quick Action Card: User CRUD -->
    <div class="stat-card">
        <div class="stat-details">
            <h3>การจัดการข้อมูล</h3>
            <a href="{{ route('users.index') }}" class="btn btn-primary btn-sm" style="margin-top: 0.5rem;" id="dashboard-crud-btn">
                เข้าสู่ระบบจัดการผู้ใช้งาน &rarr;
            </a>
        </div>
        <div class="stat-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="9" y1="9" x2="15" y2="9"></line>
                <line x1="9" y1="13" x2="15" y2="13"></line>
                <line x1="9" y1="17" x2="15" y2="17"></line>
            </svg>
        </div>
    </div>

    <!-- Quick Action Card: Profile Edit -->
    <div class="stat-card">
        <div class="stat-details">
            <h3>โปรไฟล์ของคุณ</h3>
            <a href="{{ route('profile.edit') }}" class="btn btn-secondary btn-sm" style="margin-top: 0.5rem;" id="dashboard-profile-btn">
                แก้ไขข้อมูลส่วนตัว &rarr;
            </a>
        </div>
        <div class="stat-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">ระบบล็อกอินและจัดการข้อมูล (User Management System)</h2>
    </div>
    <div class="card-body">
        <p style="margin-bottom: 1rem; color: var(--text-muted);">
            ยินดีต้อนรับเข้าสู่ระบบจัดการข้อมูลผู้ใช้งาน! ระบบนี้ถูกสร้างขึ้นเพื่อตอบสนองความต้องการทั้งหมดตามโจทย์ข้อสอบ ได้แก่:
        </p>
        <ul style="margin-left: 1.5rem; color: var(--text-muted); display: grid; gap: 0.5rem;">
            <li><strong>หน้าล็อกอิน (/login):</strong> ระบบฟอร์มล็อกอินที่ป้องกันการเข้าถึงหน้าอื่นเมื่อยังไม่ยืนยันตัวตน</li>
            <li><strong>หน้าหลัก (Dashboard):</strong> แผงควบคุมแสดงเมนูและการเชื่อมต่อไปยังส่วนอื่นๆ</li>
            <li><strong>ระบบจัดการข้อมูลผู้ใช้งาน (/users):</strong> รองรับการสร้างตารางแสดงผล, เพิ่มผู้ใช้งานใหม่, แก้ไขข้อมูลผู้ใช้ที่มีอยู่ และการลบผู้ใช้แบบครบวงจร (CRUD) พร้อมระบบแบ่งหน้า (Pagination)</li>
            <li><strong>หน้าแก้ไขโปรไฟล์ (/profile/edit):</strong> ฟังก์ชันสำหรับผู้ใช้งานที่ล็อกอินอยู่ในระบบให้สามารถจัดการปรับแต่ง ชื่อ, อีเมล และรหัสผ่านของตนเองได้</li>
        </ul>
    </div>
</div>
@endsection
