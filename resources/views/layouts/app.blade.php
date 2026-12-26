<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'منصة تعلّم')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">منصة تعلّم</a>
            <div class="navbar-nav">
                <a @class(['nav-link', 'active' => request()->routeIs('home')]) href="{{ route('home') }}">الرئيسية</a>
                <a @class(['nav-link', 'active' => request()->routeIs('courses.*')]) href="{{ route('courses.index') }}">الدورات</a>
                <a @class(['nav-link', 'active' => request()->routeIs('about')]) href="{{ route('about') }}">من نحن</a>
                <a @class(['nav-link', 'active' => request()->routeIs('contact')]) href="{{ route('contact') }}">تواصل معنا</a>
                <a @class(['nav-link', 'active' => request()->routeIs('faq')]) href="{{ route('faq') }}">الأسئلة الشائعة</a>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="bg-light text-center py-3 mt-auto">
        &copy; {{ date('Y') }} منصة تعلّم
    </footer>

</body>
</html>
