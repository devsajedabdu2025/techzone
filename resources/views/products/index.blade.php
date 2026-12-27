@extends('layouts.app')

@section('title', 'المنتجات | TechZone')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">المنتجات</h1>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            @forelse ($products as $product)
                <div class="col">
                    {{-- أول منتج وآخر منتج لهما إطار مميز --}}
                    <div @class(['product-card', 'product-card-marked' => $loop->first || $loop->last])>
                        <div class="product-image">
                            <img src="{{ asset('images/' . $product['image']) }}" alt="{{ $product['name'] }}">
                            <span class="product-number">{{ $loop->iteration }}</span>
                        </div>

                        <div class="product-body">
                            <div class="product-badges">
                                @if ($loop->first)
                                    <span class="badge text-bg-primary">أول منتج</span>
                                @endif

                                @if ($loop->last)
                                    <span class="badge text-bg-dark">آخر منتج</span>
                                @endif

                                @if ($product['price'] < 50)
                                    <span class="badge text-bg-danger">عرض خاص</span>
                                @endif
                            </div>

                            <h2 class="h5 mb-1">{{ $product['name'] }}</h2>
                            <p class="text-secondary small mb-3">{{ $product['category'] }}</p>

                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="product-price" dir="ltr">${{ $product['price'] }}</span>
                                <a href="{{ route('products.show', $product['id']) }}" class="btn btn-primary">التفاصيل</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 w-100">
                    <div class="alert alert-info text-center mb-0">لا يوجد عناصر حالياً</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
