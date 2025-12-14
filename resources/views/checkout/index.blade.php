@extends('layouts.app')
@section('title', 'Thanh toán')

@section('content')
<div class="container py-5" style="max-width: 1400px;">
    <h2 class="text-center mb-5 fw-light fs-1">Thanh toán</h2>

    <div class="row g-5">
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-white border-bottom-0 py-4">
                    <h4 class="fw-bold">Thông tin giao hàng</h4>
                </div>
                <div class="card-body p-5">
                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf
                        <div class="row g-4">
                            <div class="col-12">
                                <input type="text" name="customer_name" class="form-control form-control-lg rounded-pill" 
                                       placeholder="Họ và tên" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="customer_phone" class="form-control form-control-lg rounded-pill" 
                                       placeholder="Số điện thoại" value="{{ old('customer_phone', auth()->user()->phone ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" name="customer_email" class="form-control form-control-lg rounded-pill" 
                                       placeholder="Email (tùy chọn)" value="{{ old('customer_email', auth()->user()->email ?? '') }}">
                            </div>
                            <div class="col-12">
                                <input type="text" name="customer_address" class="form-control form-control-lg rounded-pill" 
                                       placeholder="Địa chỉ giao hàng" value="{{ old('customer_address', auth()->user()->address ?? '') }}" required>
                            </div>
                            <div class="col-12">
                                <textarea name="note" class="form-control rounded-3" rows="3" placeholder="Ghi chú (không bắt buộc)">{{ old('note') }}</textarea>
                            </div>
                        </div>

                        <div class="mt-5 text-center">
                            <button type="submit" class="btn btn-dark btn-lg px-5 rounded-pill shadow-lg fw-bold">
                                HOÀN TẤT ĐƠN HÀNG
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 sticky-top" style="top: 100px;">
                <div class="card-header bg-white border-bottom-0 py-4">
                    <h4 class="fw-bold">Đơn hàng của bạn</h4>
                </div>
                <div class="card-body">
                    @foreach(session('cart') as $item)
                    <div class="d-flex justify-content-between mb-4 pb-3 border-bottom">
                        <div class="d-flex">
                            <img src="{{ asset('storage/'.$item['image']) }}" class="rounded me-3" style="width:60px; height:60px; object-fit:cover;">
                            <div>
                                <div class="fw-bold">{{ $item['name'] }}</div>
                                <small class="text-muted">x{{ $item['quantity'] }}</small>
                            </div>
                        </div>
                        <strong>₫{{ number_format($item['price'] * $item['quantity']) }}</strong>
                    </div>
                    @endforeach

                    <div class="pt-4 border-top">
                        <div class="d-flex justify-content-between fs-4 fw-bold">
                            <span>Tổng cộng</span>
                            <span class="text-danger">₫{{ number_format(collect(session('cart'))->sum(fn($i) => $i['price'] * $i['quantity'])) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

