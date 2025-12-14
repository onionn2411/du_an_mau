@extends('layouts.app')
@section('title', $title ?? 'Sản phẩm')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-center">{{ $title }}</h2>

    @if($products->count() > 0)
        <div class="row g-4">
            @foreach($products as $product)
                @include('partials.product-card')
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $products->appends(request()->query())->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <h4>Không tìm thấy sản phẩm nào</h4>
            <a href="{{ route('home') }}" class="btn btn-dark mt-3">Quay lại trang chủ</a>
        </div>
    @endif
</div>
@endsection