```blade
@extends('layouts.app')

@section('title', 'الدعم والمساعدة - نظام إدارة الصيانة')
@section('page-heading', 'الدعم والمساعدة')

@section('content')

<div class="help-page">

    {{-- Hero Section --}}
    <section class="help-hero">
        <div class="help-hero-content">
            <span class="help-eyebrow">HELP & SUPPORT</span>

            <h1>كيف يمكننا مساعدتك؟</h1>

            <p>
                تعرّف على كيفية استخدام نظام إدارة الصيانة،
                وفهم أقسامه وقراءة المعلومات المرتبطة بطلبات الصيانة.
            </p>

            <a href="{{ route('faq') }}" class="help-hero-link">
                استكشف الأسئلة الشائعة
                <i class="bi bi-arrow-left"></i>
            </a>
        </div>

        <div class="help-hero-icon">
            <i class="bi bi-headset"></i>
        </div>
    </section>


    {{-- Quick Guide --}}
    <section class="help-section">

        <div class="help-section-heading">
            <div>
                <span class="help-eyebrow">QUICK GUIDE</span>
                <h2>دليل استخدام النظام</h2>
                <p>تعرّف على الأقسام الرئيسية وكيفية الاستفادة منها.</p>
            </div>
        </div>

        <div class="help-guide-grid">

            <article class="help-guide-card">
                <div class="help-guide-icon guide-purple">
                    <i class="bi bi-grid-1x2"></i>
                </div>

                <span class="help-step">01</span>

                <h3>لوحة التحكم</h3>

                <p>
                    تمنحك نظرة عامة على بيانات طلبات الصيانة،
                    من خلال إحصائيات توضح إجمالي الطلبات
                    وتوزيعها حسب الحالة.
                </p>

                <a href="{{ route('dashboard') }}">
                    الانتقال إلى لوحة التحكم
                    <i class="bi bi-arrow-left"></i>
                </a>
            </article>


            <article class="help-guide-card">
                <div class="help-guide-icon guide-teal">
                    <i class="bi bi-clipboard-check"></i>
                </div>

                <span class="help-step">02</span>

                <h3>طلبات الصيانة</h3>

                <p>
                    استعرض الطلبات المسجلة وتعرّف على نوع الجهاز
                    وتصنيفه ووصف المشكلة وحالتها والتكلفة.
                </p>

                <a href="{{ route('requests.index') }}">
                    استعراض الطلبات
                    <i class="bi bi-arrow-left"></i>
                </a>
            </article>


            <article class="help-guide-card">
                <div class="help-guide-icon guide-rose">
                    <i class="bi bi-file-earmark-text"></i>
                </div>

                <span class="help-step">03</span>

                <h3>تفاصيل الطلب</h3>

                <p>
                    افتح أي طلب للاطلاع على معلوماته التفصيلية،
                    بما في ذلك بيانات الجهاز وتاريخ التسجيل
                    ووصف المشكلة والتكلفة.
                </p>

                <a href="{{ route('requests.index') }}">
                    اختيار طلب
                    <i class="bi bi-arrow-left"></i>
                </a>
            </article>

        </div>
    </section>


    {{-- Status Guide --}}
    <section class="help-section status-guide-section">

        <div class="help-section-heading">
            <div>
                <span class="help-eyebrow">REQUEST STATUSES</span>
                <h2>فهم حالات الطلبات</h2>
                <p>توضيح الحالات المستخدمة لتصنيف طلبات الصيانة.</p>
            </div>
        </div>

        <div class="help-status-list">

            <div class="help-status-item">
                <div class="help-status-indicator status-pending"></div>

                <div class="help-status-content">
                    <h4>قيد الانتظار</h4>
                    <p>تم تسجيل الطلب، ولم تبدأ أعمال الصيانة الخاصة به بعد.</p>
                </div>
            </div>


            <div class="help-status-item">
                <div class="help-status-indicator status-progress"></div>

                <div class="help-status-content">
                    <h4>قيد الصيانة</h4>
                    <p>الطلب في مرحلة الفحص أو تنفيذ أعمال الصيانة.</p>
                </div>
            </div>


            <div class="help-status-item">
                <div class="help-status-indicator status-completed"></div>

                <div class="help-status-content">
                    <h4>مكتمل</h4>
                    <p>تم الانتهاء من أعمال الصيانة الخاصة بالطلب.</p>
                </div>
            </div>

        </div>
    </section>


    {{-- Bottom Navigation --}}
    <section class="help-bottom">
        <div>
            <h3>هل تريد استعراض طلبات الصيانة؟</h3>
            <p>انتقل إلى قائمة الطلبات للاطلاع على البيانات المسجلة وتفاصيلها.</p>
        </div>

        <a href="{{ route('requests.index') }}" class="help-bottom-button">
            عرض طلبات الصيانة
            <i class="bi bi-arrow-left"></i>
        </a>
    </section>

</div>

@endsection
```