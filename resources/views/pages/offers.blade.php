@extends('layouts.app')

@section('title', 'العروض | TechZone')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">العروض</h1>

        <div class="offer-box">
            <div>
                <span class="badge text-bg-danger mb-3">عرض خاص</span>
                <h2>منتجات بأقل من 50$</h2>
                <p class="mb-0">
                    كل منتج سعره أقل من 50$ تظهر عليه شارة «عرض خاص» في صفحة المنتجات، حتى تصل إليه بسهولة.
                </p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg flex-shrink-0">تصفح المنتجات</a>
        </div>
    </div>
@endsection
