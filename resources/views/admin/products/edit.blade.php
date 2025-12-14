@extends('admin.layout')
@section('title', 'Sửa sản phẩm - '.$product->name)

@section('content')
<h3 class="mb-4">Sửa sản phẩm</h3>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="mb-3">
                <label>Tên sản phẩm *</label>
                <input type="text" name="name" class="form-control form-control-lg" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="mb-3">
                <label>Slug *</label>
                <input type="text" name="slug" class="form-control" value="{{ old('slug', $product->slug) }}" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Giá gốc *</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Giá khuyến mãi</label>
                    <input type="number" name="sale_price" class="form-control" value="{{ old('sale_price', $product->sale_price) }}">
                </div>
            </div>
            <div class="mb-3">
                <label>Số lượng tồn kho *</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" required>
            </div>
            <div class="mb-3">
                <label>Danh mục *</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($categories as $id => $name)
                        <option value="{{ $id }}" {{ old('category_id', $product->category_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Mô tả</label>
                <textarea name="description" class="form-control" rows="6">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <label>SKU (không thể sửa)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" class="form-control bg-light" value="{{ $product->sku }}" readonly>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Ảnh hiện tại</label><br>
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" class="img-fluid rounded shadow mb-3">
                        @endif
                        <label>Thay ảnh mới</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="featured" class="form-check-input" id="featured" {{ $product->featured ? 'checked' : '' }}>
                        <label class="form-check-label" for="featured">Sản phẩm nổi bật</label>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg w-100">Cập nhật sản phẩm</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary w-100 mt-2">Quay lại</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection