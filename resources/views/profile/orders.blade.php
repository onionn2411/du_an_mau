@extends('layouts.app')
@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center">Đơn hàng của tôi</h2>

    @if($orders->count() > 0)
        <div class="row g-4">
            @foreach($orders as $order)
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Mã đơn: #{{ $order->id }}</strong>
                                <span class="ms-3">| Ngày đặt: {{ $order->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }} fs-6">
                                {{ $order->status == 'completed' ? 'Đã giao' : ($order->status == 'cancelled' ? 'Đã hủy' : 'Chờ xử lý') }}
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    @foreach($order->items as $item)
                                        <div class="d-flex align-items-center mb-3">
                                            <img src="{{ asset('storage/'.$item->product->image) }}" style="width:60px; height:60px; object-fit:cover;" class="rounded me-3">
                                            <div>
                                                <strong>{{ $item->product_name }}</strong><br>
                                                <small class="text-muted">{{ $item->variant ?? '' }} × {{ $item->quantity }}</small>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="col-md-4 text-end">
                                    <p class="h5 text-danger fw-bold">{{ number_format($order->total) }}₫</p>
                                    <a href="{{ route('profile.order.show', $order) }}" class="btn btn-outline-dark btn-sm">Xem chi tiết →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-bag-x fs-1 text-muted"></i>
            <p class="mt-3 text-muted">Bạn chưa có đơn hàng nào</p>
            <a href="{{ route('home') }}" class="btn btn-dark">Tiếp tục mua sắm</a>
        </div>
    @endif
</div>
@endsection