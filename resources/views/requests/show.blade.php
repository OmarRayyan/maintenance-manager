
@extends('layouts.app')

@section('title', 'تفاصيل طلب الصيانة - ' . $request['device_name'])
@section('page-heading', 'تفاصيل الطلب')

@section('content')

<div class="request-details-page">

    @php
        $categoryClass = match ($request['category']) {
            'Computer & Office Equipment' => 'category-computer',
            'Home Appliances' => 'category-home',
            'Consumer Electronics' => 'category-electronics',
            default => 'category-default',
        };

        $categoryIcon = match ($request['category']) {
            'Computer & Office Equipment' => 'bi-pc-display',
            'Home Appliances' => 'bi-house-gear',
            'Consumer Electronics' => 'bi-phone',
            default => 'bi-tools',
        };

        $statusClass = match ($request['status']) {
            'قيد الانتظار' => 'status-pending',
            'قيد الصيانة' => 'status-progress',
            'مكتمل' => 'status-completed',
            default => '',
        };
    @endphp

    {{-- Page Header --}}
    <div class="details-page-header mb-4">
        <div>
            <span class="section-eyebrow">REQUEST DETAILS</span>
            <h1>تفاصيل طلب الصيانة</h1>
            <p>عرض المعلومات الكاملة للجهاز وطلب الصيانة.</p>
        </div>

        <a href="{{ route('requests.index') }}" class="details-back-link">
            <i class="bi bi-arrow-right"></i>
            العودة للطلبات
        </a>
    </div>


    {{-- Main Details Card --}}
    <article class="request-details-card {{ $categoryClass }}">

        {{-- Details Card Header --}}
        <div class="details-card-header">

            <div class="details-header-info">
                <span class="details-request-label">MAINTENANCE REQUEST</span>
                <h2>طلب رقم #{{ $request['id'] }}</h2>
                <span class="details-device-name">
                    {{ $request['device_name'] }}
                </span>
            </div>

            <span class="request-status {{ $statusClass }}">
                {{ $request['status'] }}
            </span>

        </div>


        {{-- Device Identity --}}
        <div class="details-device-section">

            <div class="details-device-icon">
                <i class="bi {{ $categoryIcon }}"></i>
            </div>

            <div class="details-device-info">
                <span>فئة الجهاز</span>
                <h3>{{ $request['category'] }}</h3>
            </div>

        </div>


        {{-- Information Grid --}}
        <div class="details-information">

            <div class="details-section-title">
                <i class="bi bi-info-circle"></i>
                <h3>معلومات الطلب</h3>
            </div>

            <div class="details-info-grid">

                <div class="details-info-item">
                    <span class="details-info-label">
                        <i class="bi bi-calendar3"></i>
                        تاريخ تقديم الطلب
                    </span>

                    <strong>{{ $request['created_at'] }}</strong>
                </div>

                <div class="details-info-item">
                    <span class="details-info-label">
                        <i class="bi bi-currency-dollar"></i>
                        التكلفة التقديرية
                    </span>

                    <strong class="details-cost">
                        {{ $request['cost'] }} $
                    </strong>
                </div>

            </div>

        </div>


        {{-- Problem Description --}}
        <div class="details-description-section">

            <div class="details-section-title">
                <i class="bi bi-card-text"></i>
                <h3>وصف المشكلة</h3>
            </div>

            <div class="details-description">
                {{ $request['issue_description'] }}
            </div>

        </div>


        {{-- Discount Notice --}}
        @if ($request['cost'] < 50)
            <div class="details-discount">
                <span class="discount-icon">
                    <i class="bi bi-tag"></i>
                </span>

                <div>
                    <strong>تكلفة منخفضة</strong>
                    <p>  تُصنّف تكلفة هذا الطلب ضمن فئة التكاليف المنخفضة </p>
                </div>
            </div>
        @endif


        {{-- Footer --}}
        <div class="details-card-footer">

            <a href="{{ route('requests.index') }}" class="details-primary-button">
                <i class="bi bi-arrow-right"></i>
                العودة لجميع الطلبات
            </a>

            <span class="details-reference">
                REQUEST #{{ $request['id'] }}
            </span>

        </div>

    </article>

</div>

@endsection
