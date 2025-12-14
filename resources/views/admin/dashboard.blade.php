@extends('admin.layout')

@section('title', 'Dashboard - Apple Store VN')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Tổng quan hệ thống</h3>
    <div class="text-muted">Cập nhật: {{ now()->format('d/m/Y H:i') }}</div>
</div>

<!-- 4 Card thống kê -->
<div class="row g-4 mb-5">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body d-flex align-items-center">
                <i class="bi bi-box-seam fs-1 me-3"></i>
                <div>
                    <h4 class="mb-0">{{ \App\Models\Product::count() }}</h4>
                    <small>Tổng sản phẩm</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body d-flex align-items-center">
                <i class="bi bi-cart-check fs-1 me-3"></i>
                <div>
                    <h4 class="mb-0">{{ \App\Models\Order::where('status', 'pending')->count() }}</h4>
                    <small>Đơn hàng mới</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm bg-info text-white">
            <div class="card-body d-flex align-items-center">
                <i class="bi bi-people fs-1 me-3"></i>
                <div>
                    <h4 class="mb-0">{{ \App\Models\User::count() }}</h4>
                    <small>Người dùng</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm bg-warning text-white">
            <div class="card-body d-flex align-items-center">
                <i class="bi bi-currency-dollar fs-1 me-3"></i>
                <div>
                    <h4 class="mb-0">₫{{ number_format(\App\Models\Order::whereDate('created_at', today())->where('status', 'completed')->sum('total') ?: 0, 0, ',', '.') }}</h4>
                    <small>Doanh thu hôm nay</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2 Biểu đồ -->
<div class="row g-4 mb-5">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Doanh thu 7 ngày gần nhất</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Sản phẩm theo danh mục</h5>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Bảng đơn hàng mới nhất -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Đơn hàng mới nhất</h5>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-light">Xem tất cả</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-dark table-striped mb-0">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Thời gian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Order::latest()->take(5)->get() as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ number_format($order->total) }}₫</td>
                        <td>
                            <span class="badge bg-{{ $order->status == 'completed' ? 'success' : 'warning' }}">
                                {{ $order->status == 'completed' ? 'Hoàn thành' : 'Chờ xử lý' }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d/m H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Chưa có đơn hàng nào</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // === DOANH THU 7 NGÀY GẦN NHẤT – DỮ LIỆU THẬT ===
        const revenueCtx = document.getElementById('revenueChart');
        if (revenueCtx) {
            new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode([
                        now()->subDays(6)->format('d/m'),
                        now()->subDays(5)->format('d/m'),
                        now()->subDays(4)->format('d/m'),
                        now()->subDays(3)->format('d/m'),
                        now()->subDays(2)->format('d/m'),
                        now()->subDays(1)->format('d/m'),
                        now()->format('d/m')
                    ]) !!},
                    datasets: [{
                        label: 'Doanh thu (triệu ₫)',
                        data: {!! json_encode([
                            \App\Models\Order::whereDate('created_at', now()->subDays(6))->where('status', 'completed')->sum('total') / 1000000,
                            \App\Models\Order::whereDate('created_at', now()->subDays(5))->where('status', 'completed')->sum('total') / 1000000,
                            \App\Models\Order::whereDate('created_at', now()->subDays(4))->where('status', 'completed')->sum('total') / 1000000,
                            \App\Models\Order::whereDate('created_at', now()->subDays(3))->where('status', 'completed')->sum('total') / 1000000,
                            \App\Models\Order::whereDate('created_at', now()->subDays(2))->where('status', 'completed')->sum('total') / 1000000,
                            \App\Models\Order::whereDate('created_at', now()->subDays(1))->where('status', 'completed')->sum('total') / 1000000,
                            \App\Models\Order::whereDate('created_at', today())->where('status', 'completed')->sum('total') / 1000000,
                        ]) !!},
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13,110,253,0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        // === SẢN PHẨM THEO DANH MỤC – DỮ LIỆU THẬT ===
        const categoryCtx = document.getElementById('categoryChart');
        if (categoryCtx) {
            new Chart(categoryCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode(\App\Models\Category::pluck('name')->toArray()) !!},
                    datasets: [{
                        data: {!! json_encode(\App\Models\Category::withCount('products')->pluck('products_count')->toArray()) !!},
                        backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#6f42c1', '#fd7e14', '#20c997']
                    }]
                },
                options: {
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }
    });
</script>
@endpush