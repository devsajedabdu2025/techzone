@extends('layouts.app')

@section('title', $product['name'] . ' | TechZone')

@section('content')
    <div class="container py-5">
        <div class="details-card">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <img src="{{ asset('images/' . $product['image']) }}" class="page-image" alt="{{ $product['name'] }}">
                </div>

                <div class="col-lg-6">
                    <h1>{{ $product['name'] }}</h1>
                    <p class="product-price fs-2" dir="ltr">${{ $product['price'] }}</p>

                    @if ($product['price'] < 50)
                        <span class="badge text-bg-danger mb-3">عرض خاص</span>
                    @endif

                    <table class="table">
                        <tbody>
                            <tr>
                                <th scope="row">رقم المنتج</th>
                                <td>{{ $product['id'] }}</td>
                            </tr>
                            <tr>
                                <th scope="row">التصنيف</th>
                                <td>{{ $product['category'] }}</td>
                            </tr>
                            <tr>
                                <th scope="row">الوصف</th>
                                <td>{{ $product['description'] }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">الرجوع إلى قائمة المنتجات</a>
                </div>
            </div>
        </div>
    </div>
@endsection
