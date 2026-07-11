@extends('layouts.app')

@section('title', 'เข้าสู่ระบบ - UserCenter')

@section('content')
<div class="auth-wrapper">
    <div class="card login-card">
        <div class="card-header">
            <h2 class="card-title">เข้าสู่ระบบ</h2>
        </div>
        
        <div class="card-body">
            <!-- Global validation alerts -->
            @if ($errors->any() && !$errors->has('email') && !$errors->has('password'))
                <div class="alert alert-danger" id="login-errors-alert">
                    <ul style="margin-left: 1rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" id="login-form">
                @csrf

                <!-- Email Input -->
                <div class="form-group">
                    <label for="email" class="form-label">อีเมลผู้ใช้งาน (Email Address)</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        value="{{ old('email') }}" 
                        autocomplete="username" 
                        placeholder="example@domain.com"
                        required
                        autofocus
                    >
                    @error('email')
                        <span class="invalid-feedback" id="email-error-msg">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="form-group" style="margin-bottom: 2rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <label for="current-password" class="form-label" style="margin-bottom: 0;">รหัสผ่าน (Password)</label>
                    </div>
                    <input 
                        type="password" 
                        id="current-password" 
                        name="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        autocomplete="current-password" 
                        placeholder="ป้อนรหัสผ่านของคุณ"
                        required
                    >
                    @error('password')
                        <span class="invalid-feedback" id="password-error-msg">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-block" id="btn-login-submit">
                    ลงชื่อเข้าใช้งาน
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
