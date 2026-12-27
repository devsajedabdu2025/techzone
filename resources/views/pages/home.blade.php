@extends('layouts.app')

@section('title', 'الرئيسية | TechZone')

@section('content')
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <h1>أجهزتك التقنية من مكان واحد</h1>
                    <p class="lead">
                        هواتف ولابتوبات وسماعات وساعات ذكية وإكسسوارات، مع تفاصيل وأسعار واضحة لكل منتج.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">تصفح المنتجات</a>
                        <a href="{{ route('offers') }}" class="btn btn-outline-light btn-lg">شاهد العروض</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="{{ asset('images/laptop.jpg') }}" class="hero-image" alt="لابتوب محمول">
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <h2 class="mb-4">أقسام المتجر</h2>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 justify-content-center">
            <div class="col">
                <a href="{{ route('products.show', 1) }}" class="category-card">
                    <img src="{{ asset('images/phone.jpg') }}" alt="">
                    <span>الهواتف الذكية</span>
                </a>
            </div>
            <div class="col">
                <a href="{{ route('products.show', 2) }}" class="category-card">
                    <img src="{{ asset('images/laptop.jpg') }}" alt="">
                    <span>أجهزة اللابتوب</span>
                </a>
            </div>
            <div class="col">
                <a href="{{ route('products.show', 3) }}" class="category-card">
                    <img src="{{ asset('images/headphones.jpg') }}" alt="">
                    <span>السماعات</span>
                </a>
            </div>
            <div class="col">
                <a href="{{ route('products.show', 4) }}" class="category-card">
                    <img src="{{ asset('images/watch.jpg') }}" alt="">
                    <span>الساعات الذكية</span>
                </a>
            </div>
            <div class="col">
                <a href="{{ route('products.show', 5) }}" class="category-card">
                    <img src="{{ asset('images/keyboard.jpg') }}" alt="">
                    <span>لوحات المفاتيح</span>
                </a>
            </div>
        </div>
    </section>
@endsection
