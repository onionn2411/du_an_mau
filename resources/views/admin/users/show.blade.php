@extends('admin.layout')
@section('title', 'Chi tiết tài khoản #'.$user->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-gradient text-white text-center py-4" style="background: linear-gradient(135deg, #1e3c72, #2a5298);">
                <h3 class="mb-0">Chi tiết tài khoản</h3>
                <p class="mb-0 opacity-75">ID: #{{ $user->id }} • Đăng ký: {{ $user->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="card-body p-5">
                <div class="text-center mb-5">
                    <div class="avatar bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:120px;height:120px;">
                        <i class="bi bi-person-fill fs-1 text-primary"></i>
                    </div>
                    <h4 class="fw-bold">{{ $user->name }}</h4>
                    <p class="text-muted">{{ $user->email }}</p>
                    <span class="badge rounded-pill px-4 py-2 fs-6 {{ $user->role === 'admin' ? 'bg-danger' : 'bg-primary' }}">
                        {{ $user->role === 'admin' ? 'Quản trị viên' : 'Khách hàng' }}
                    </span>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted">Số điện thoại</label>
                        <p class="fs-5">{{ $user->phone ?? '<span class="text-muted">Chưa có</span>' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted">Địa chỉ</label>
                        <p class="fs-5">{{ $user->address ?? '<span class="text-muted">Chưa cập nhật</span>' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted">Trạng thái</label>
                        <p>
                            @if($user->status === 'banned')
                                <span class="badge bg-danger px-3 py-2">Đã khóa</span>
                            @else
                                <span class="badge bg-success px-3 py-2">Hoạt động</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted">Thời gian khóa</label>
                        <p class="fs-5">{{ $user->banned_at?->diffForHumans() ?? 'Chưa từng bị khóa' }}</p>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning btn-lg px-5 rounded-pill shadow">
                        Chỉnh sửa tài khoản
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-lg px-5 rounded-pill">
                        ← Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection