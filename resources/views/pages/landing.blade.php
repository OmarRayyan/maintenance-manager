
@extends('layouts.landing')

@section('title', 'نظام إدارة طلبات الصيانة')

@section('content')

<div class="landing-page">

    {{-- Header --}}
    <header class="landing-header">

        <a href="{{ route('home') }}" class="landing-brand">
            <span class="landing-brand-icon">
                <i class="bi bi-tools"></i>
            </span>

            <span class="landing-brand-name">
                <strong>MAINTENANCE</strong>
                <small>MANAGER</small>
            </span>
        </a>

        <nav class="landing-nav">
            <a href="{{ route('about') }}">عن النظام</a>
            <a href="{{ route('faq') }}">الأسئلة الشائعة</a>
        </nav>

        <a href="{{ route('dashboard') }}" class="landing-header-link">
            الدخول إلى النظام
            <i class="bi bi-arrow-left"></i>
        </a>

    </header>


    {{-- Main Hero --}}
    <main class="landing-hero">

        {{-- Text Content --}}
        <section class="landing-content">

            <span class="landing-label">
                <span class="landing-label-dot"></span>
                نظام إدارة طلبات الصيانة
            </span>

            <h1>
                كل طلبات الصيانة.
                <span>في مكان واحد.</span>
            </h1>

            <p class="landing-description">
                واجهة موحدة لتنظيم طلبات صيانة الأجهزة،
                واستعراض بياناتها، ومتابعة حالاتها
                والوصول إلى تفاصيلها بسهولة.
            </p>

            <div class="landing-actions">

                <a href="{{ route('dashboard') }}" class="landing-primary-button">
                    <i class="bi bi-grid-1x2"></i>
                    الدخول إلى لوحة التحكم
                    <i class="bi bi-arrow-left"></i>
                </a>

                <a href="{{ route('about') }}" class="landing-secondary-link">
                    تعرّف على النظام
                    <i class="bi bi-arrow-left"></i>
                </a>

            </div>

            <div class="landing-divider"></div>

            <div class="landing-highlights">

                <div class="landing-highlight">
                    <i class="bi bi-clipboard-check"></i>
                    <span>تنظيم الطلبات</span>
                </div>

                <div class="landing-highlight">
                    <i class="bi bi-activity"></i>
                    <span>متابعة الحالات</span>
                </div>

                <div class="landing-highlight">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>تفاصيل واضحة</span>
                </div>

            </div>

        </section>


        {{-- Visual Panel --}}
        <section class="landing-visual">

            <div class="visual-decoration visual-decoration-one"></div>
            <div class="visual-decoration visual-decoration-two"></div>

            <div class="visual-top-label">
                <span class="visual-status-dot"></span>
                MAINTENANCE MANAGEMENT
            </div>

            <div class="visual-main-icon">
                <i class="bi bi-tools"></i>
            </div>

            <div class="visual-orbit orbit-one"></div>
            <div class="visual-orbit orbit-two"></div>

            <div class="visual-floating-card floating-card-top">
                <span class="floating-icon floating-purple">
                    <i class="bi bi-clipboard-check"></i>
                </span>

                <span>
                    <strong>طلبات الصيانة</strong>
                    <small>إدارة منظمة</small>
                </span>
            </div>

            <div class="visual-floating-card floating-card-bottom">
                <span class="floating-icon floating-teal">
                    <i class="bi bi-graph-up-arrow"></i>
                </span>

                <span>
                    <strong>متابعة الحالة</strong>
                    <small>رؤية أوضح للطلبات</small>
                </span>
            </div>

            <div class="visual-bottom-label">
                <span>ORGANIZE.</span>
                <span>MONITOR.</span>
                <span>MANAGE.</span>
            </div>

        </section>

    </main>


    {{-- Footer --}}
    <footer class="landing-footer">

        <span>
            © {{ date('Y') }} Maintenance Manager
        </span>

        <span>
            نظام لإدارة ومتابعة طلبات الصيانة
        </span>

    </footer>

</div>

@endsection
