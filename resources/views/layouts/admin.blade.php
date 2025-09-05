<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة التحكم')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #f7f8fa; }
        .sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: 240px;
            height: 100vh;
            background: linear-gradient(135deg, #2b5876 0%, #4e4376 100%);
            color: #fff;
            z-index: 1000;
        }
        .main-content {
            margin-right: 240px;
        }
        .sidebar a { color: #fff; text-decoration: none; display: block; padding: 10px 20px; transition: background 0.2s; }
        .sidebar a.active, .sidebar a:hover { background: rgba(255,255,255,0.1); border-right: 4px solid #ffc107; }
        .sidebar .logo { font-size: 1.5rem; font-weight: bold; padding: 20px; text-align: center; }
        .admin-navbar {
            background: #fff;
            border-bottom: 1px solid #eee;
            position: fixed;
            top: 0;
            right: 240px;
            left: 0;
            z-index: 1040;
            height: 56px;
            display: flex;
            align-items: center;
        }
        .main-content {
            margin-top: 56px;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                width: 100vw;
                right: 0;
            }
            .admin-navbar {
                right: 0;
            }
            .main-content {
                margin-right: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex">
    <nav class="sidebar flex-shrink-0 p-0">
        <div class="logo mb-4">AboodProg Admin</div>
        @auth
            <a href="{{ route('admin.dashboard') }}" class="@if(request()->routeIs('admin.dashboard')) active @endif"><i class="fa fa-home me-2"></i>الرئيسية</a>
            <a href="{{ route('admin.courses.index') }}" class="@if(request()->routeIs('admin.courses.*')) active @endif"><i class="fa fa-graduation-cap me-2"></i>الكورسات</a>
            <a href="{{ route('admin.projects.index') }}" class="@if(request()->routeIs('admin.projects.*')) active @endif"><i class="fa fa-briefcase me-2"></i>المشاريع</a>
            <a href="{{ route('admin.posts.index') }}" class="@if(request()->routeIs('admin.posts.*')) active @endif"><i class="fa fa-blog me-2"></i>المقالات</a>
            <a href="{{ route('admin.services.index') }}" class="@if(request()->routeIs('admin.services.*')) active @endif"><i class="fa fa-cogs me-2"></i>الخدمات</a>
            <a href="{{ route('admin.pages.index') }}" class="@if(request()->routeIs('admin.pages.*')) active @endif"><i class="fa fa-file-alt me-2"></i>الصفحات</a>
            <a href="{{ route('admin.social_links.index') }}" class="@if(request()->routeIs('admin.social_links.*')) active @endif"><i class="fa fa-share-alt me-2"></i>روابط التواصل</a>
            <a href="{{ route('admin.contact_messages.index') }}" class="@if(request()->routeIs('admin.contact_messages.*')) active @endif"><i class="fa fa-envelope me-2"></i>رسائل التواصل</a>
            <a href="{{ route('admin.reports.index') }}" class="@if(request()->routeIs('admin.reports.*')) active @endif"><i class="fa fa-chart-line me-2"></i>التقارير</a>
            <a href="{{ route('admin.profile.edit') }}" class="@if(request()->routeIs('admin.profile.*')) active @endif"><i class="fa fa-user me-2"></i>الملف الشخصي</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa fa-sign-out-alt me-2"></i>تسجيل الخروج</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
        @endauth
    </nav>
    <div class="flex-grow-1 main-content">
        <nav class="admin-navbar navbar navbar-expand navbar-light px-4">
            <span class="navbar-brand">@yield('title', 'لوحة التحكم')</span>
        </nav>
        <main class="p-4">
            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
