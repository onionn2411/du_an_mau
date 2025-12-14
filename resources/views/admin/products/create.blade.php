@extends('admin.layout')
@section('title', 'Thêm sản phẩm mới')
@section('content')
<h3 class="mb-4">Thêm sản phẩm mới</h3>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <!-- HIỂN THỊ LỖI VALIDATION -->
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <div class="row">
        <div class="col-md-8">
            <div class="mb-3">
                <label class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Slug (tự động nếu bỏ trống)</label>
                <input type="text" name="slug" class="form-control">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Giá gốc <span class="text-danger">*</span></label>
                    <input type="number" name="price" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Giá khuyến mãi</label>
                    <input type="number" name="sale_price" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Danh mục <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($categories as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả chi tiết</label>
                <textarea name="description" class="form-control" rows="6"></textarea>
            </div>
        </div>

        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Ảnh sản phẩm <span class="text-danger">*</span></label>
                <input type="file" name="image" class="form-control" accept="image/*" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Số lượng tồn kho <span class="text-danger">*</span></label>
                <input type="number" name="stock" class="form-control" value="1" min="0" required>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="featured" value="1" class="form-check-input" id="featured">
                <label class="form-check-label" for="featured">Sản phẩm nổi bật</label>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-success btn-lg">Thêm sản phẩm</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary mt-2">Quay lại</a>
            </div>
        </div>
    </div>
</form>
@endsection