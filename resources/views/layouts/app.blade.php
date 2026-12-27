<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TechZone | متجر الأجهزة التقنية')</title>

    {{-- Bootstrap 5 بنسخة RTL من CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css">
    {{-- تنسيقات الموقع --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark site-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}" dir="ltr">Tech<span>Zone</span></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"
                    aria-controls="mainMenu" aria-expanded="false" aria-label="فتح القائمة">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" @class(['nav-link', 'active' => request()->routeIs('home')])>الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('products.index') }}" @class(['nav-link', 'active' => request()->routeIs('products.*')])>المنتجات</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('offers') }}" @class(['nav-link', 'active' => request()->routeIs('offers')])>العروض</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('about') }}" @class(['nav-link', 'active' => request()->routeIs('about')])>من نحن</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('contact') }}" @class(['nav-link', 'active' => request()->routeIs('contact')])>تواصل معنا</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('admin.*')])>لوحة الإدارة</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            جميع الحقوق محفوظة &copy; {{ date('Y') }} <span dir="ltr">TechZone</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
