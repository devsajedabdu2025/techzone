@extends('layouts.app')

@section('title', 'لوحة الإدارة | TechZone')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">لوحة الإدارة</h1>

        <div class="row">
            <div class="col-md-6 col-lg-4">
                <div class="info-card">
                    <h2 class="h5">عدد المنتجات في المتجر</h2>
                    <p class="products-count">{{ $productsCount }}</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">عرض المنتجات</a>
                </div>
            </div>
        </div>
    </div>
@endsection
