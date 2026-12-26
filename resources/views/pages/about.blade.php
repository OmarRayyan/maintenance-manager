
@extends('layouts.app')

@section('title', 'من نحن - مركز الصيانة')
@section('page-heading', 'عن النظام')

@section('content')

<div class="about-page">

    {{-- Hero Section --}}
    <section class="about-hero">

        <div class="about-hero-content">
            <span class="section-eyebrow">ABOUT THE SYSTEM</span>

            <h1>
                إدارة الصيانة
                <span>بشكل أكثر تنظيمًا.</span>
            </h1>

            <p>
                نظام لإدارة طلبات صيانة الأجهزة، يوفّر طريقة منظمة
                لاستعراض بيانات الطلبات وتصنيفات الأجهزة ومتابعة
                حالات الصيانة والوصول إلى التفاصيل من واجهة موحدة.
            </p>

            <div class="about-tech">
                <span class="about-tech-icon">
                    <i class="bi bi-code-slash"></i>
                </span>
                <span>Developed with Laravel</span>
            </div>
        </div>

        <div class="about-hero-visual">
            <div class="about-visual-circle">
                <div class="about-visual-icon">
                    <i class="bi bi-tools"></i>
                </div>
            </div>

            <span class="about-floating-icon floating-one">
                <i class="bi bi-clipboard-check"></i>
            </span>

            <span class="about-floating-icon floating-two">
                <i class="bi bi-gear"></i>
            </span>
        </div>

    </section>


    {{-- Project Overview --}}
    <section class="about-overview-section">

        <div class="section-heading mb-4">
            <div>
                <span class="section-eyebrow">PROJECT OVERVIEW</span>
                <h2>عن المشروع</h2>
            </div>
        </div>

        <div class="about-overview-card">
            <div class="about-overview-icon">
                <i class="bi bi-window-stack"></i>
            </div>

            <div>
                <h3>منصة موحدة لتنظيم معلومات الصيانة</h3>

                <p>
                    يهدف المشروع إلى تقديم واجهة تساعد على تنظيم
                    بيانات طلبات الصيانة وعرضها بطريقة واضحة،
                    بدءًا من معلومات الجهاز وتصنيفه، وصولًا إلى
                    وصف المشكلة وحالة الطلب والتكلفة التقديرية.
                    كما يتيح استعراض تفاصيل كل طلب بصورة مستقلة،
                    بما يجعل الوصول إلى المعلومات ومتابعتها أكثر سهولة.
                </p>
            </div>
        </div>

    </section>


    {{-- Features Section --}}
    <section class="about-features-section">

        <div class="section-heading mb-4">
            <div>
                <span class="section-eyebrow">WHAT WE OFFER</span>
                <h2>ما الذي يميز النظام؟</h2>
                <p>
                    مجموعة من الخصائص التي تساعد على تنظيم
                    وعرض معلومات الصيانة.
                </p>
            </div>
        </div>

        <div class="row g-3">

            <div class="col-12 col-md-4">
                <article class="about-feature-card feature-violet">
                    <div class="about-feature-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>

                    <h3>سهولة الوصول</h3>

                    <p>
                        الوصول إلى بيانات الطلبات وتفاصيلها
                        من خلال واجهة واضحة ومنظمة.
                    </p>
                </article>
            </div>

            <div class="col-12 col-md-4">
                <article class="about-feature-card feature-teal">
                    <div class="about-feature-icon">
                        <i class="bi bi-tools"></i>
                    </div>

                    <h3>تنوع تصنيفات الأجهزة</h3>

                    <p>
                        تنظيم الطلبات وفق فئات الأجهزة
                        لتسهيل استعراضها والتمييز بينها.
                    </p>
                </article>
            </div>

            <div class="col-12 col-md-4">
                <article class="about-feature-card feature-rose">
                    <div class="about-feature-icon">
                        <i class="bi bi-receipt"></i>
                    </div>

                    <h3>وضوح المعلومات</h3>

                    <p>
                        عرض حالة الطلب ووصف المشكلة
                        والتاريخ والتكلفة التقديرية.
                    </p>
                </article>
            </div>

        </div>

    </section>


    {{-- Workflow Section --}}
    <section class="about-workflow-section">

        <div class="section-heading mb-4">
            <div>
                <span class="section-eyebrow">SYSTEM WORKFLOW</span>
                <h2>كيف ينظم النظام بيانات الصيانة؟</h2>
                <p>
                    طريقة عرض ومتابعة معلومات طلبات الصيانة.
                </p>
            </div>
        </div>

        <div class="about-workflow">

            <div class="workflow-step">
                <span class="workflow-number">01</span>

                <div>
                    <h3>استعراض الطلبات</h3>
                    <p>الاطلاع على قائمة طلبات الصيانة وتصنيفات الأجهزة.</p>
                </div>
            </div>

            <div class="workflow-connector"></div>

            <div class="workflow-step">
                <span class="workflow-number">02</span>

                <div>
                    <h3>متابعة الحالات</h3>
                    <p>التعرف على المرحلة الحالية لكل طلب صيانة.</p>
                </div>
            </div>

            <div class="workflow-connector"></div>

            <div class="workflow-step">
                <span class="workflow-number">03</span>

                <div>
                    <h3>مراجعة التفاصيل</h3>
                    <p>عرض بيانات الجهاز ووصف المشكلة والتاريخ والتكلفة.</p>
                </div>
            </div>

        </div>

    </section>


    {{-- Developer Section --}}
    <section class="about-developer-section">

        <div class="section-heading mb-4">
            <div>
                <span class="section-eyebrow">THE DEVELOPER</span>
                <h2>عن المطور</h2>
                <p>
                    معلومات حول مطور النظام ووسائل التواصل معه.
                </p>
            </div>
        </div>

        <div class="about-developer-card">

            <div class="developer-avatar">
                <i class="bi bi-person"></i>
            </div>

            <div class="developer-info">
                <span class="developer-role">SYSTEM DEVELOPER</span>
                <h3>عمر ريان</h3>

                <p>
                    تطوير وتصميم النظام ضمن مشروع أكاديمي
                    يهدف إلى تطبيق مفاهيم تطوير مواقع الويب
                    باستخدام إطار العمل Laravel.
                </p>

                <a href="https://wa.me/97059788429"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="developer-contact">
                    <i class="bi bi-whatsapp"></i>
                    التواصل مع المطور
                </a>
            </div>

            <div class="developer-decoration">
                <i class="bi bi-code-square"></i>
            </div>

        </div>

    </section>


    {{-- Bottom CTA --}}
    <section class="about-cta">

        <div>
            <span class="about-cta-label">MAINTENANCE MANAGEMENT</span>
            <h2>استكشف نظام إدارة الصيانة.</h2>
            <p>
                انتقل إلى لوحة التحكم واستعرض الإحصائيات
                وطلبات الصيانة المسجلة في النظام.
            </p>
        </div>

        <a href="{{ route('dashboard') }}" class="about-cta-button">
            الذهاب إلى لوحة التحكم
            <i class="bi bi-arrow-left"></i>
        </a>

    </section>

</div>

@endsection
