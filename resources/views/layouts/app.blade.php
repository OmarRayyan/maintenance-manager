
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'نظام إدارة طلبات الصيانة')</title>

    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <!-- Sidebar -->
    <aside class="app-sidebar">

<a href="{{ route('dashboard') }}" class="sidebar-brand">
    <span class="brand-icon">
        <i class="bi bi-tools"></i>
    </span>
    <span>مركز الصيانة</span>
</a>

        <div class="sidebar-label">لوحة التحكم</div>

        <nav class="sidebar-nav">

            <a href="{{ route('dashboard') }}"
   @class(['sidebar-link', 'active' => request()->routeIs('dashboard')])>
                <i class="bi bi-grid"></i>
                <span>لوحة التحكم</span>
            </a>

            <a href="{{ route('requests.index') }}"
               @class(['sidebar-link', 'active' => request()->routeIs('requests.*')])>
                <i class="bi bi-clipboard-check"></i>
                <span>طلبات الصيانة</span>
            </a>

        </nav>

        <div class="sidebar-label mt-4">المعلومات</div>

        <nav class="sidebar-nav">

            <a href="{{ route('about') }}"
               @class(['sidebar-link', 'active' => request()->routeIs('about')])>
                <i class="bi bi-info-circle"></i>
                <span>من نحن</span>
            </a>

            <a href="{{ route('contact') }}"
               @class(['sidebar-link', 'active' => request()->routeIs('contact')])>
                <i class="bi bi-headset"></i>
                <span>الدعم والمساعدة </span>
            </a>

            <a href="{{ route('faq') }}"
               @class(['sidebar-link', 'active' => request()->routeIs('faq')])>
                <i class="bi bi-question-circle"></i>
                <span>الأسئلة الشائعة</span>
            </a>

        </nav>

        <div class="sidebar-footer">
            نظام إدارة طلبات الصيانة
        </div>

    </aside>

    <!-- Main Content -->
    <div class="app-main">

        <header class="app-topbar">
            <h1 class="topbar-title">@yield('page-heading', 'نظام إدارة طلبات الصيانة')</h1>

            <span class="text-muted small">
                <i class="bi bi-calendar3 ms-1"></i>
                {{ date('Y') }}
            </span>
        </header>

        <main class="app-content">
            @yield('content')
        </main>

        <footer class="app-footer">
            جميع الحقوق محفوظة &copy; {{ date('Y') }} - نظام إدارة طلبات الصيانة
        </footer>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
