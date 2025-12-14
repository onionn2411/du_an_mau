@extends('admin.layout')
@section('title', 'Danh sách sản phẩm')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Danh sách sản phẩm</h3>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary rounded-pill">
        <i class="bi bi-plus-lg"></i> Thêm sản phẩm
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>SKU</th>
                        <th>Ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                        <th>Tồn kho</th>
                        <th>Nổi bật</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                    <tr>
                        <td class="fw-bold">#{{ $p->id }}</td>
                        <td><code class="bg-light text-dark px-2 py-1 rounded">{{ $p->sku }}</code></td>
                        <td>
                            @if($p->image)
                                <img src="{{ asset('storage/'.$p->image) }}" width="60" class="rounded shadow-sm" alt="{{ $p->name }}">
                            @else
                                <div class="bg-secondary rounded" style="width:60px;height:60px;"></div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold">{{ Str::limit($p->name, 40) }}</div>
                            <small class="text-muted">{{ $p->slug }}</small>
                        </td>
                        <td>{{ $p->category?->name ?? '—' }}</td>
                        <td>
                            <div class="fw-bold text-success">{{ number_format($p->price) }}₫</div>
                            @if($p->sale_price)
                                <del class="text-muted small">{{ number_format($p->sale_price) }}₫</del>
                            @endif
                        </td>
                        <td><span class="badge bg-info">{{ $p->stock }}</span></td>
                        <td>
                            @if($p->featured)
                                <i class="bi bi-star-fill text-warning"></i>
                            @else
                                <i class="bi bi-star text-muted"></i>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.products.show', $p) }}" class="btn btn-sm btn-outline-info" title="Xem chi tiết">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline-warning" title="Sửa">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa"
                                            onclick="return confirm('Xóa sản phẩm này? Không thể khôi phục!')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1"></i><br>
                            Chưa có sản phẩm nào
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-light">
        {{ $products->links() }}
    </div>
</div>
@endsection