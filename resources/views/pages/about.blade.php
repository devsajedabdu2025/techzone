@extends('layouts.app')

@section('title', 'من نحن | TechZone')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">من نحن</h1>

        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <p class="lead">TechZone متجر إلكتروني تجريبي للأجهزة التقنية والإلكترونيات.</p>
                <p>
                    نجمع في مكان واحد الهواتف الذكية وأجهزة اللابتوب والسماعات والساعات الذكية ولوحات المفاتيح
                    والإكسسوارات، ونعرض لكل منتج صورته وسعره ووصفه حتى تختار ما يناسبك بسهولة.
                </p>
                <h2 class="h4 mt-4">هدفنا</h2>
                <p>أن تجد الجهاز المناسب لدراستك أو عملك بسرعة، وبمعلومات بسيطة ومفهومة.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">تصفح المنتجات</a>
            </div>
            <div class="col-lg-5">
                <img src="{{ asset('images/headphones.jpg') }}" class="page-image" alt="سماعات لاسلكية">
            </div>
        </div>
    </div>
@endsection
