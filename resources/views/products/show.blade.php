@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container my-5">
    <div class="row">
        <!-- Ảnh sản phẩm -->
        <div class="col-md-6">
            <div class="text-center">
                <img src="{{ asset('storage/' . $product->image) }}"
                    class="img-fluid rounded shadow" alt="{{ $product->name }}" style="max-height: 500px;">
                @if($product->images)
                    <div class="row mt-3">
                        @foreach(json_decode($product->images, true) as $img)
                            <div class="col-3">
                                <img src="{{ asset('storage/' . $img) }}" class="img-thumbnail" style="height: 80px; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Thông tin sản phẩm -->
        <div class="col-md-6">
            <h1 class="display-5 fw-bold">{{ $product->name }}</h1>
            
            <div class="my-4">
                @if($product->sale_price)
                    <span class="fs-1 text-danger fw-bold">₫{{ number_format($product->sale_price, 0, ',', '.') }}</span>
                    <del class="text-muted ms-3">₫{{ number_format($product->price, 0, ',', '.') }}</del>
                    <span class="badge bg-danger ms-2">GIẢM {{ round((1 - $product->sale_price/$product->price)*100) }}%</span>
                @else
                    <span class="fs-1 fw-bold">₫{{ number_format($product->price, 0, ',', '.') }}</span>
                @endif
            </div>

            <p class="lead text-muted">{!! nl2br(e($product->description)) !!}</p>

            <div class="my-4">
                <span class="text-success fw-bold">Còn {{ $product->stock }} sản phẩm</span>
            </div>

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <div class="d-flex gap-3 align-items-center">
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control w-25">
                    <button type="submit" class="btn btn-dark btn-lg px-5">
                        <i class="bi bi-cart-plus"></i> Thêm vào giỏ hàng
                    </button>
                </div>
            </form>

            <div class="mt-4 alert alert-info">
                <i class="bi bi-shield-check"></i> Bảo hành chính hãng 12 tháng • 
                Đổi trả trong 30 ngày • 
                Giao hàng miễn phí toàn quốc
            </div>
        </div>
    </div>

    <!-- Sản phẩm liên quan -->
    @if($related->count() > 0)
    <div class="my-5">
        <h3 class="text-center mb-4">Sản phẩm liên quan</h3>
        <div class="row g-4">
            @foreach($related as $item)
                @include('partials.product-card')
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection