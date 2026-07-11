@extends('layouts.app')

@section('title', 'แก้ไขโปรไฟล์ส่วนตัว - UserCenter')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">แก้ไขโปรไฟล์ส่วนตัว</h2>
        </div>
        
        <div class="card-body">
            <form action="{{ route('profile.update') }}" method="POST" id="edit-profile-form">
                @csrf
                @method('PUT')

                <!-- Name Input -->
                <div class="form-group">
                    <label for="name" class="form-label">ชื่อ-นามสกุลของคุณ</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name', $user->name) }}" 
                        placeholder="ป้อนชื่อและนามสกุลของคุณ"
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
                        value="{{ old('email', $user->email) }}" 
                        placeholder="example@domain.com"
                        required
                    >
                    @error('email')
                        <span class="invalid-feedback" id="email-error">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Password Input (Optional) -->
                <div class="form-group" style="padding: 1rem; background-color: var(--bg-main); border-radius: var(--radius-sm); border: 1px dashed var(--border-color); margin-bottom: 1.5rem;">
                    <div style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.75rem;">
                        เปลี่ยนรหัสผ่านใหม่ (เว้นว่างไว้หากไม่ต้องการเปลี่ยน)
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">รหัสผ่านใหม่ (New Password)</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            placeholder="อย่างน้อย 8 ตัวอักษร"
                        >
                        @error('password')
                            <span class="invalid-feedback" id="password-error">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="password_confirmation" class="form-label">ยืนยันรหัสผ่านใหม่ (Confirm New Password)</label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            class="form-control" 
                            placeholder="ป้อนรหัสผ่านใหม่อีกครั้งเพื่อยืนยัน"
                        >
                    </div>
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary" id="btn-cancel-profile">ยกเลิก</a>
                    <button type="submit" class="btn btn-primary" id="btn-submit-profile">บันทึกข้อมูลส่วนตัว</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
