
@extends('layouts.app')

@section('title', 'طلبات الصيانة - مركز الصيانة')
@section('page-heading', 'طلبات الصيانة')

@section('content')

<div class="requests-page">

    <div class="requests-header mb-4">
        <div>
            <span class="section-eyebrow">REQUEST MANAGEMENT</span>
            <h1>جميع طلبات الصيانة</h1>
            <p>تابع الطلبات المسجلة واطّلع على تفاصيل كل جهاز وحالة صيانته.</p>
        </div>

        <div class="requests-total">
            <span class="total-icon">
                <i class="bi bi-clipboard-data"></i>
            </span>
            <div>
                <strong>{{ count($requests) }}</strong>
                <span>إجمالي الطلبات</span>
            </div>
        </div>
    </div>

    <div class="row g-3">

        @forelse ($requests as $request)

            <div class="col-12 col-md-6 col-xl-4">

                <article @class([
                    'request-card h-100',
                    'category-computer' => $request['category'] === 'Computer & Office Equipment',
                    'category-home' => $request['category'] === 'Home Appliances',
                    'category-electronics' => $request['category'] === 'Consumer Electronics',
                    'request-card-first' => $loop->first,
                    'request-card-last' => $loop->last,
                ])>

                    <div class="request-card-header">
                       <span class="request-number">
    <i class="bi bi-hash"></i>
    {{ $loop->iteration }}
</span>

                        <span @class([
                            'request-status',
                            'status-pending' => $request['status'] === 'قيد الانتظار',
                            'status-progress' => $request['status'] === 'قيد الصيانة',
                            'status-completed' => $request['status'] === 'مكتمل',
                        ])>
                            {{ $request['status'] }}
                        </span>
                    </div>

                    <div class="request-card-body">

                        <div class="request-visual">
                            <div class="request-device-icon">

                                @if ($request['category'] === 'Computer & Office Equipment')
                                    <i class="bi bi-pc-display"></i>
                                @elseif ($request['category'] === 'Home Appliances')
                                    <i class="bi bi-house-gear"></i>
                                @elseif ($request['category'] === 'Consumer Electronics')
                                    <i class="bi bi-phone"></i>
                                @else
                                    <i class="bi bi-tools"></i>
                                @endif

                            </div>

                            <span class="request-category-label">
                                {{ $request['category'] }}
                            </span>
                        </div>

                        <h2>{{ $request['device_name'] }}</h2>
                           @if ($request['cost'] < 50)
                             <span class="request-low-cost-badge">
                                 تكلفة منخفضة
                             </span>
                             @endif
                             
                        <div class="request-description">
                            <span class="description-label">وصف المشكلة</span>
                            <p>{{ $request['issue_description'] }}</p>
                        </div>

                    </div>

                    <div class="request-card-footer">

                        <div class="request-cost">
                            <span>التكلفة التقديرية</span>
                            <strong>{{ $request['cost'] }} $</strong>
                        </div>

                        <a href="{{ route('requests.show', $request['id']) }}"
                           class="request-details-link">
                            عرض التفاصيل
                            <i class="bi bi-arrow-left"></i>
                        </a>

                    </div>

                </article>

            </div>

        @empty

            <div class="col-12">
                <div class="requests-empty">
                    <i class="bi bi-inbox"></i>
                    <h3>لا توجد طلبات صيانة</h3>
                    <p>لم يتم تسجيل أي طلبات حتى الآن.</p>
                </div>
            </div>

        @endforelse

    </div>

</div>

@endsection
