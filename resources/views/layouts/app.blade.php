<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ระบบจัดการข้อมูลผู้ใช้งาน')</title>
    <meta name="description" content="ระบบจัดการข้อมูลผู้ใช้งานและเข้าสู่ระบบ พัฒนาด้วย Laravel 8">
    
    <!-- Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Header / Navigation -->
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="{{ route('dashboard') }}" class="nav-brand" id="nav-brand-link">
                    UserCenter
                </a>

                @auth
                <div class="nav-links">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" id="nav-link-dashboard">
                        หน้าแรก
                    </a>
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" id="nav-link-users">
                        จัดการผู้ใช้งาน
                    </a>
                    <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}" id="nav-link-profile">
                        แก้ไขโปรไฟล์
                    </a>
                </div>

                <div class="nav-actions">
                    <span class="user-profile-badge" id="logged-in-username">
                        {{ auth()->user()->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;" id="logout-form">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm" id="btn-logout" title="ออกจากระบบ">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; vertical-align: middle;">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            ออกจากระบบ
                        </button>
                    </form>
                </div>
                @else
                <div class="nav-links">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm" id="nav-login-btn">เข้าสู่ระบบ</a>
                </div>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <div class="container">
            <!-- Flash Session Notifications -->
            @if (session('status'))
                <div class="alert alert-success" id="alert-success-session">
                    <span>{{ session('status') }}</span>
                    <button class="alert-close" onclick="this.parentElement.remove();">&times;</button>
                </div>
            @endif

            @if ($errors->has('error'))
                <div class="alert alert-danger" id="alert-danger-session">
                    <span>{{ $errors->first('error') }}</span>
                    <button class="alert-close" onclick="this.parentElement.remove();">&times;</button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; {{ date('Y') }} UserCenter System. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
