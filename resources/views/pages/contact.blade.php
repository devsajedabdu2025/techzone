@extends('layouts.app')

@section('title', 'تواصل معنا | TechZone')

@section('content')
    <div class="container py-5">
        <h1 class="mb-2">تواصل معنا</h1>
        <p class="text-secondary mb-4">عندك سؤال عن منتج؟ راسلنا أو اتصل بنا.</p>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-card">
                    <h2 class="h5">البريد الإلكتروني</h2>
                    <a href="mailto:{{ $email }}" dir="ltr">{{ $email }}</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <h2 class="h5">الهاتف</h2>
                    <a href="tel:{{ $phone }}" dir="ltr">{{ $phone }}</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <h2 class="h5">العنوان</h2>
                    <span>{{ $address }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
