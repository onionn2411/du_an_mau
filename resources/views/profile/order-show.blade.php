@extends('layouts.app')
@section('title', 'Chi tiết đơn hàng #{{ $order->id }}')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-dark text-white text-center py-4">
                    <h3>Chi tiết đơn hàng #{{ $order->id }}</h3>
                    <p class="mb-0">Ngày đặt: {{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="card-body p-5">
                    <div class="row g-5">
                        <!-- Thông tin đơn hàng -->
                        <div class="col-md-6">
                            <h5>Thông tin nhận hàng</h5>
                            <hr>
                            <p><strong>Họ tên:</strong> {{ $order->customer_name }}</p>
                            <p><strong>Số điện thoại:</strong> {{ $order->customer_phone }}</p>
                            <p><strong>Địa chỉ:</strong> {{ $order->customer_address }}</p>
                            <p><strong>Trạng thái:</strong>
                                <span class="badge bg-{{ $order->status == 'completed' ? 'success' : 'warning' }} fs-6">
                                    {{ $order->status == 'completed' ? 'Đã giao hàng' : 'Chờ xử lý' }}
                                </span>
                            </p>
                        </div>

                        <!-- Tổng tiền -->
                        <div class="col-md-6 text-md-end">
                            <h5>Tổng thanh toán</h5>
                            <hr>
                            <h3 class="text-danger">{{ number_format($order->total) }}₫</h3>
                        </div>
                    </div>

                    <h5 class="mt-5">Sản phẩm đã đặt</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Số lượng</th>
                                    <th>Giá</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td class="d-flex align-items-center">
                                        <img src="{{ asset('storage/'.$item->product->image) }}" style="width:60px; height:60px; object-fit:cover;" class="me-3 rounded">
                                        {{ $item->product_name }}
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->price) }}₫</td>
                                    <td>{{ number_format($item->price * $item->quantity) }}₫</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('profile.orders') }}" class="btn btn-outline-dark">← Quay lại đơn hàng</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
