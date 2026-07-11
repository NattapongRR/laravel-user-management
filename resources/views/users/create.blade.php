@extends('layouts.app')

@section('title', 'เพิ่มผู้ใช้งานใหม่ - UserCenter')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">เพิ่มผู้ใช้งานใหม่</h2>
            <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm" id="btn-back-to-users">
                ย้อนกลับ
            </a>
        </div>
        
        <div class="card-body">
            <form action="{{ route('users.store') }}" method="POST" id="create-user-form">
                @csrf

                <!-- Name Input -->
                <div class="form-group">
                    <label for="name" class="form-label">ชื่อ-นามสกุล</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name') }}" 
                        placeholder="ป้อนชื่อและนามสกุล"
                        required
                    >
                    @error('name')
                        <span class="invalid-feedback" id="name-error">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Email Input -->
                <div class="form-group">
                    <label for="email" class="form-label">อีเมล (Email Address)</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        value="{{ old('email') }}" 
                        placeholder="example@domain.com"
                        required
                    >
                    @error('email')
                        <span class="invalid-feedback" id="email-error">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="form-group">
                    <label for="password" class="form-label">รหัสผ่าน (Password)</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        placeholder="อย่างน้อย 8 ตัวอักษร"
                        required
                    >
                    @error('password')
                        <span class="invalid-feedback" id="password-error">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Password Confirmation Input -->
                <div class="form-group" style="margin-bottom: 2rem;">
                    <label for="password_confirmation" class="form-label">ยืนยันรหัสผ่าน (Confirm Password)</label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        class="form-control" 
                        placeholder="ป้อนรหัสผ่านอีกครั้งเพื่อยืนยัน"
                        required
                    >
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary" id="btn-cancel-create">ยกเลิก</a>
                    <button type="submit" class="btn btn-primary" id="btn-submit-create">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
