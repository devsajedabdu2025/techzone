@extends('layouts.app')

@section('title', 'الصفحة غير موجودة | TechZone')

@section('content')
    <div class="container py-5 text-center">
        <p class="error-code">404</p>
        <h1>الصفحة غير موجودة</h1>
        <p class="text-secondary mb-4">الرابط الذي فتحته غير صحيح، أو أن المنتج غير متوفر.</p>

        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('home') }}" class="btn btn-primary">العودة إلى الرئيسية</a>
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">تصفح المنتجات</a>
        </div>
    </div>
@endsection
