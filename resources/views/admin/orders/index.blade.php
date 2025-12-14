@extends('admin.layout')

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<h3 class="mb-4">Quản lý đơn hàng</h3>

<div class="table-responsive">
    <table class="table table-dark table-striped">
        <thead>
            <tr>
                <th>Mã</th>
                <th>Khách hàng</th>
                <th>SĐT</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Ngày đặt</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $o)
            <tr>
                <td>#{{ $o->id }}</td>
                <td>{{ $o->customer_name }}</td>
                <td>{{ $o->customer_phone }}</td>
                <td>{{ number_format($o->total ?? 0) }}₫</td>
                <td>
                    <form action="{{ route('admin.orders.update', $o) }}" method="POST" style="display:inline">
                        @csrf @method('PATCH')
                        <select name="status" onchange="if(confirm('Bạn có chắc muốn thay đổi trạng thái đơn hàng này?')) this.form.submit()" class="form-select form-select-sm">
                            <option value="pending" {{ $o->status == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                            <option value="processing" {{ $o->status == 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                            <option value="completed" {{ $o->status == 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                            <option value="cancelled" {{ $o->status == 'cancelled' ? 'selected' : '' }}>Hủy</option>
                        </select>
                    </form>
                </td>
                <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted">Chưa có đơn hàng</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $orders->links() }}
</div>
@endsection
