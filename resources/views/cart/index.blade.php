@extends('layouts.app')
@section('title', 'Giỏ hàng')

@section('content')
<div class="container py-5" style="max-width: 1400px;">
    <h2 class="text-center mb-5 fw-light fs-1">Giỏ hàng</h2>

    @if(session('cart') && count(session('cart')) > 0)
        <div class="row g-5">
            <!-- Danh sách sản phẩm -->
            <div class="col-lg-8">
                @foreach(session('cart') as $id => $item)
                <div class="card border-0 shadow-sm rounded-3 mb-4 overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="{{ asset('storage/'.$item['image']) }}" 
                                 class="img-fluid rounded-start" style="height: 100%; object-fit: cover;" alt="{{ $item['name'] }}">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body d-flex flex-column h-100">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h4 class="fw-bold mb-1">{{ $item['name'] }}</h4>
                                        <p class="text-muted mb-0">₫{{ number_format($item['price']) }}</p>
                                    </div>
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger p-0">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                </div>

                                <div class="mt-auto d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <button class="btn btn-outline-apple rounded-circle qty-btn" data-id="{{ $id }}" data-change="-1">
                                            <i class="bi bi-dash"></i>
                                        </button>
                                        <span class="fw-bold fs-5 w-50px text-center qty-display" data-id="{{ $id }}">{{ $item['quantity'] }}</span>
                                        <button class="btn btn-outline-apple rounded-circle qty-btn" data-id="{{ $id }}" data-change="1">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                    <h4 class="text-danger fw-bold item-total" data-price="{{ $item['price'] }}" data-qty="{{ $item['quantity'] }}">
                                        ₫{{ number_format($item['price'] * $item['quantity']) }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Tổng tiền cố định -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg rounded-3 sticky-top" style="top: 100px;">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-4">Tổng cộng</h3>
                        <div class="d-flex justify-content-between mb-3 fs-4">
                            <span>Tạm tính</span>
                            <strong id="subtotal" class="text-danger">
                                ₫{{ number_format(collect(session('cart'))->sum(fn($i) => $i['price'] * $i['quantity'])) }}
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between mb-4 fs-3 fw-bold">
                            <span>Thành tiền</span>
                            <strong id="total-price" class="text-danger">
                                ₫{{ number_format(collect(session('cart'))->sum(fn($i) => $i['price'] * $i['quantity'])) }}
                            </strong>
                        </div>
                        <small class="text-muted d-block mb-4">(Đã bao gồm thuế VAT nếu có)</small>

                        <a href="{{ route('checkout') }}" class="btn btn-dark btn-lg w-100 rounded-pill py-3 fw-bold shadow-lg">
                            TIẾN HÀNH THANH TOÁN
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-link text-muted w-100 mt-3">
                            ← Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-bag display-1 text-muted mb-4"></i>
            <h3 class="text-muted">Giỏ hàng trống</h3>
            <a href="{{ route('home') }}" class="btn btn-outline-dark btn-lg rounded-pill px-5 mt-3">
                Mua sắm ngay
            </a>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function updateCart() {
        let total = 0;
        document.querySelectorAll('.item-total').forEach(el => {
            const price = parseInt(el.dataset.price);
            const qty = parseInt(el.dataset.qty);
            const subtotal = price * qty;
            el.textContent = '₫' + subtotal.toLocaleString('vi-VN');
            total += subtotal;
        });
        document.getElementById('subtotal').textContent = '₫' + total.toLocaleString('vi-VN');
        document.getElementById('total-price').textContent = '₫' + total.toLocaleString('vi-VN');
    }

    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const change = parseInt(this.dataset.change);
            const display = document.querySelector(`.qty-display[data-id="${id}"]`);
            const itemTotal = document.querySelector(`.item-total[data-id="${id}"]`);
            let qty = parseInt(display.textContent) + change;
            if (qty < 1) qty = 1;

            fetch(`/cart/update/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ quantity: qty })
            })
            .then(() => {
                display.textContent = qty;
                itemTotal.dataset.qty = qty;
                updateCart();
            });
        });
    });

    updateCart();
});
</script>

<style>
    .btn-outline-apple {
        width: 40px; height: 40px;
        border: 2px solid #ddd;
        display: flex; align-items: center; justify-content: center;
    }
    .btn-outline-apple:hover { border-color: #000; background: #f5f5f7; }
    .w-50px { width: 50px; }
</style>
@endsection