
@extends('layouts.app')

@section('title', 'الصفحة غير موجودة - 404')

@section('page-heading', 'الصفحة غير موجودة')

@section('content')
<div class="error-page">
    <div class="error-content">

        <div class="error-code">404</div>

        <div class="error-icon">
            <i class="bi bi-compass"></i>
        </div>

        <h2>يبدو أنك وصلت إلى طريق غير موجود!</h2>

        <p>
            الصفحة التي تحاول الوصول إليها غير متاحة.
            ربما يكون الرابط غير صحيح أو أن الصفحة لم تعد موجودة.
        </p>

        <a href="{{ route('dashboard') }}" class="btn error-home-btn">
            <i class="bi bi-grid-1x2"></i>
            العودة إلى لوحة التحكم
        </a>

    </div>
</div>
@endsection
