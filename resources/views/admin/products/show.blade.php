@extends('admin.layout')
@section('title', 'Chi tiết sản phẩm - '.$product->name)

@section('content')
<div class="row">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center p-4">
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" class="img-fluid rounded shadow" style="max-height: 400px;">
                @else
                    <div class="bg-secondary rounded" style="height:400px;"></div>
                @endif
                <h4 class="mt-3">{{ $product->name }}</h4>
                <p class="text-muted">SKU: <code>{{ $product->sku }}</code></p>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white">
                <h4>Thông tin chi tiết</h4>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th width="180">Tên sản phẩm</th><td><strong>{{ $product->name }}</strong></td></tr>
                    <tr><th>Slug</th><td><code>{{ $product->slug }}</code></td></tr>
                    <tr><th>SKU</th><td><code class="bg-primary text-white px-3 py-1 rounded">{{ $product->sku }}</code></td></tr>
                    <tr><th>Danh mục</th><td>{{ $product->category?->name ?? '—' }}</td></tr>
                    <tr><th>Giá gốc</th><td class="text-success fw-bold">{{ number_format($product->price) }}₫</td></tr>
                    <tr><th>Giá sale</th><td>{{ $product->sale_price ? number_format($product->sale_price).'₫' : '—' }}</td></tr>
                    <tr><th>Tồn kho</th><td><span class="badge bg-info fs-6">{{ $product->stock }}</span></td></tr>
                    <tr><th>Nổi bật</th><td>{{ $product->featured ? 'Có' : 'Không' }}</td></tr>
                    <tr><th>Ngày tạo</th><td>{{ $product->created_at->format('d/m/Y H:i') }}</td></tr>
                    <tr><th>Mô tả</th><td>{!! $product->description ? nl2br(e($product->description)) : '<em class="text-muted">Chưa có mô tả</em>' !!}</td></tr>
                </table>

                <div class="mt-4">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Sửa sản phẩm
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                        ← Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection