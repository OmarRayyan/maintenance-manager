```blade
@extends('layouts.app')

@section('title', 'الأسئلة الشائعة - نظام إدارة الصيانة')
@section('page-heading', 'الأسئلة الشائعة')

@section('content')

<div class="faq-page">

    {{-- FAQ Hero --}}
    <section class="faq-hero">
        <div>
            <span class="help-eyebrow">FREQUENTLY ASKED QUESTIONS</span>
            <h1>الأسئلة الشائعة</h1>
            <p>
                إجابات عن أبرز الاستفسارات المتعلقة باستخدام نظام إدارة الصيانة
                واستعراض بيانات الطلبات.
            </p>
        </div>

        <div class="faq-hero-icon">
            <i class="bi bi-patch-question"></i>
        </div>
    </section>


    {{-- FAQ Accordion --}}
    <section class="faq-content">

        <div class="faq-section-heading">
            <span class="help-eyebrow">NEED TO KNOW</span>
            <h2>كيف يمكننا مساعدتك؟</h2>
            <p>اختر السؤال للاطلاع على الإجابة.</p>
        </div>

        <div class="accordion faq-accordion" id="faqAccordion">

            {{-- Question 1 --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapseOne"
                            aria-expanded="true"
                            aria-controls="collapseOne">
                        كيف يمكنني استعراض طلبات الصيانة؟
                    </button>
                </h2>

                <div id="collapseOne"
                     class="accordion-collapse collapse show"
                     aria-labelledby="headingOne"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">
                        انتقل إلى قسم «طلبات الصيانة» من القائمة الجانبية،
                        وستظهر أمامك قائمة بالطلبات المسجلة مع معلومات
                        الجهاز وحالته وتكلفته.
                    </div>
                </div>
            </div>


            {{-- Question 2 --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo"
                            aria-expanded="false"
                            aria-controls="collapseTwo">
                        كيف يمكنني الاطلاع على تفاصيل طلب معين؟
                    </button>
                </h2>

                <div id="collapseTwo"
                     class="accordion-collapse collapse"
                     aria-labelledby="headingTwo"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">
                        من صفحة طلبات الصيانة، اضغط على زر «التفاصيل»
                        الخاص بالطلب الذي تريد الاطلاع عليه،
                        وستظهر معلومات الجهاز ووصف المشكلة وتاريخ التسجيل والتكلفة.
                    </div>
                </div>
            </div>


            {{-- Question 3 --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapseThree"
                            aria-expanded="false"
                            aria-controls="collapseThree">
                        ماذا تعني حالات طلبات الصيانة؟
                    </button>
                </h2>

                <div id="collapseThree"
                     class="accordion-collapse collapse"
                     aria-labelledby="headingThree"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">
                        <ul>
                            <li><strong>قيد الانتظار:</strong> لم تبدأ أعمال الصيانة بعد.</li>
                            <li><strong>قيد الصيانة:</strong> الطلب في مرحلة الفحص أو تنفيذ أعمال الصيانة.</li>
                            <li><strong>مكتمل:</strong> انتهت أعمال الصيانة الخاصة بالطلب.</li>
                        </ul>
                    </div>
                </div>
            </div>


            {{-- Question 4 --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingFour">
                    <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapseFour"
                            aria-expanded="false"
                            aria-controls="collapseFour">
                        هل التكلفة المعروضة نهائية؟
                    </button>
                </h2>

                <div id="collapseFour"
                     class="accordion-collapse collapse"
                     aria-labelledby="headingFour"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">
                        التكلفة الظاهرة هي القيمة المسجلة ضمن بيانات كل طلب
                        في النظام، وهي مخصصة لعرض المعلومات ضمن المشروع.
                    </div>
                </div>
            </div>


            {{-- Question 5 --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingFive">
                    <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapseFive"
                            aria-expanded="false"
                            aria-controls="collapseFive">
                        هل يمكن إضافة طلب صيانة جديد من خلال النظام؟
                    </button>
                </h2>

                <div id="collapseFive"
                     class="accordion-collapse collapse"
                     aria-labelledby="headingFive"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">
                        الإصدار الحالي من المشروع مخصص لاستعراض بيانات طلبات
                        الصيانة المسجلة مسبقًا، ولا يتضمن نموذجًا لإضافة طلبات جديدة.
                    </div>
                </div>
            </div>

        </div>
    </section>


    {{-- FAQ Footer --}}
    <section class="faq-footer">
        <div>
            <h3>لم تجد الإجابة التي تبحث عنها؟</h3>
            <p>يمكنك الرجوع إلى صفحة الدعم والمساعدة للاطلاع على دليل استخدام النظام.</p>
        </div>

        <a href="{{ route('contact') }}" class="faq-footer-button">
            الدعم والمساعدة
            <i class="bi bi-arrow-left"></i>
        </a>
    </section>

</div>

@endsection
```