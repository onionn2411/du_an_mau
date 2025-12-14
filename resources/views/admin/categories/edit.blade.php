@extends('admin.layout')
@section('title', 'Sửa danh mục')
@section('content')
<h3>Sửa danh mục: {{ $category->name }}</h3>

<form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Tên danh mục</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
    </div>
    <div class="mb-3">
        <label>Slug</label>
        <input type="text" name="slug" class="form-control" value="{{ old('slug', $category->slug) }}" required>
    </div>
    <div class="mb-3">
        <label>Ảnh hiện tại</label><br>
        @if($category->image)
            <img src="{{ asset('storage/'.$category->image) }}" width="150" class="mb-2 rounded">
        @endif
        <input type="file" name="image" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Cập nhật</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Quay lại</a>
</form>
@endsection