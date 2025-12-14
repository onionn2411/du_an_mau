@extends('layouts.app')
@section('title', 'Trang chủ')

@section('content')
@include('partials.banner-slider')

<!-- Danh mục -->
<div class="container my-5">
    <h2 class="text-center mb-5">Danh mục sản phẩm</h2>
    <div class="row g-4">
        @if(!empty($categories) && $categories->count() > 0)
            @foreach($categories as $cat)
                <div class="col-md-3">
                    <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm text-center h-100">
                            <img src="{{ asset('storage/' . $cat->image) }}" class="card-img-top" alt="{{ $cat->name }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title text-dark">{{ $cat->name }}</h5>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        @endif
    </div>
</div>

<!-- Sản phẩm nổi bật -->
<div class="container my-5">
    <h2 class="text-center mb-5">Sản phẩm nổi bật</h2>
    <div class="row g-4">
        @if(!empty($featured) && $featured->count() > 0)
            @foreach($featured as $product)
                @include('partials.product-card')
            @endforeach
        @else
            <p class="text-center">Chưa có sản phẩm nổi bật.</p>
        @endif
    </div>
</div>

<!-- Sản phẩm mới -->
<div class="bg-white py-5">
    <div class="container">
        <h2 class="text-center mb-5">Sản phẩm mới nhất</h2>
        <div class="row g-4">
            @if(!empty($newProducts) && $newProducts->count() > 0)
                @foreach($newProducts as $product)
                    @include('partials.product-card')
                @endforeach
            @else
                <div class="col-12 text-center">
                    <p>Chưa có sản phẩm mới nào.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection