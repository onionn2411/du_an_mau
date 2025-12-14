@extends('layouts.app')
@section('title', 'Đặt hàng thành công')

@section('content')
<div class="container py-5 text-center">
    <i class="bi bi-check-circle-fill text-success" style="font-size: 100px;"></i>
    <h1 class="my-4">Đặt hàng thành công!</h1>
    <p class="lead">Cảm ơn bạn đã mua sắm tại Apple Store VN</p>
    <p>Đơn hàng của bạn đã được ghi nhận. Chúng tôi sẽ liên hệ sớm nhất!</p>
    <div class="mt-5">
        <a href="{{ route('home') }}" class="btn btn-primary btn-lg rounded-pill px-5">Tiếp tục mua sắm</a>
        <a href="{{ route('profile.orders') }}" class="btn btn-outline-secondary btn-lg rounded-pill px-5">Xem đơn hàng</a>
    </div>
</div>
@endsection