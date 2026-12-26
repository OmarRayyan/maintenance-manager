
@extends('layouts.app')

@section('title', 'لوحة التحكم - مركز الصيانة')
@section('page-heading', 'نظرة عامة')

@section('content')

<div class="dashboard-page">

    {{-- Welcome Section --}}
    <section class="dashboard-welcome mb-4">
        <div class="welcome-content">
            <span class="welcome-eyebrow">MAINTENANCE MANAGEMENT</span>

            <h1>مرحبًا بك في مركز الصيانة</h1>

            <p>
                تابع طلبات الصيانة، واطّلع على حالة العمل
                من مكان واحد.
            </p>

            <a href="{{ route('requests.index') }}" class="btn dashboard-primary-btn">
                <i class="bi bi-arrow-left"></i>
                استعراض طلبات الصيانة
            </a>
        </div>

        <div class="welcome-decoration">
            <i class="bi bi-tools"></i>
        </div>
    </section>


    {{-- Statistics Section --}}
    <section class="dashboard-section mb-4">

        <div class="section-heading mb-3">
            <div>
                <span class="section-eyebrow">OVERVIEW</span>
                <h2>ملخص الطلبات</h2>
                <p>نظرة سريعة على أداء مركز الصيانة.</p>
            </div>
        </div>

        <div class="row g-3">

            {{-- Total Requests --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-violet">
                    <div class="stat-card-top">
                        <span class="stat-icon">
                            <i class="bi bi-clipboard-data"></i>
                        </span>
                        <span class="stat-label">إجمالي الطلبات</span>
                    </div>

                    <div class="stat-value">
                        {{ $stats['total'] }}
                    </div>

                    <div class="stat-description">
                        جميع طلبات الصيانة المسجلة
                    </div>
                </div>
            </div>

            {{-- Pending Requests --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-rose">
                    <div class="stat-card-top">
                        <span class="stat-icon">
                            <i class="bi bi-clock-history"></i>
                        </span>
                        <span class="stat-label">قيد الانتظار</span>
                    </div>

                    <div class="stat-value">
                        {{ $stats['pending'] }}
                    </div>

                    <div class="stat-description">
                        طلبات بانتظار بدء العمل
                    </div>
                </div>
            </div>

            {{-- In Progress Requests --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-teal">
                    <div class="stat-card-top">
                        <span class="stat-icon">
                            <i class="bi bi-gear-wide-connected"></i>
                        </span>
                        <span class="stat-label">قيد الصيانة</span>
                    </div>

                    <div class="stat-value">
                        {{ $stats['in_progress'] }}
                    </div>

                    <div class="stat-description">
                        أجهزة يجري العمل على صيانتها
                    </div>
                </div>
            </div>

            {{-- Completed Requests --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-dark">
                    <div class="stat-card-top">
                        <span class="stat-icon">
                            <i class="bi bi-check2-circle"></i>
                        </span>
                        <span class="stat-label">مكتملة</span>
                    </div>

                    <div class="stat-value">
                        {{ $stats['completed'] }}
                    </div>

                    <div class="stat-description">
                        طلبات انتهت صيانتها
                    </div>
                </div>
            </div>

        </div>
    </section>


    {{-- Quick Access Section --}}
    <section class="dashboard-section">

        <div class="section-heading mb-3">
            <div>
                <span class="section-eyebrow">QUICK ACCESS</span>
                <h2>الوصول السريع</h2>
                <p>انتقل مباشرة إلى القسم الذي تحتاجه.</p>
            </div>
        </div>

        <div class="quick-access-card">
            <div class="quick-access-icon">
                <i class="bi bi-clipboard2-check"></i>
            </div>

            <div class="quick-access-info">
                <h3>طلبات الصيانة</h3>
                <p>
                    استعرض جميع الطلبات، وتحقق من تفاصيل الأجهزة
                    وحالة كل طلب.
                </p>
            </div>

            <a href="{{ route('requests.index') }}" class="quick-access-link">
                عرض الطلبات
                <i class="bi bi-arrow-left"></i>
            </a>
        </div>

    </section>

</div>

@endsection
