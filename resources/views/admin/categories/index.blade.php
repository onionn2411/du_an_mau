@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h3>Quản lý danh mục</h3>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Thêm danh mục</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-dark table-striped">
    <thead>
        <tr><th>ID</th><th>Tên</th><th>Slug</th><th>Hành động</th></tr>
    </thead>
    <tbody>
        @foreach($categories as $c)
        <tr>
            <td>{{ $c->id }}</td>
            <td>{{ $c->name }}</td>
            <td>{{ $c->slug }}</td>
            <td>
                <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" style="display:inline">
                    <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-warning btn-sm">Sửa</a>
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Xóa thật?')">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $categories->links() }}
@endsection