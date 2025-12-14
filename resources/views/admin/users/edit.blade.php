@extends('admin.layout')
@section('title', 'Chỉnh sửa tài khoản #'.$user->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-gradient text-white text-center py-4" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                <h3 class="mb-0"><i class="bi bi-person-gear fs-2"></i> Chỉnh sửa tài khoản</h3>
                <p class="mb-0 opacity-75">ID: #{{ $user->id }} • Đăng ký: {{ $user->created_at->format('d/m/Y') }}</p>
            </div>
            <div class="card-body p-5">
                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Họ và tên</label>
                            <input type="text" name="name" class="form-control form-control-lg rounded-pill" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg rounded-pill" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control form-control-lg rounded-pill" value="{{ old('phone', $user->phone) }}" placeholder="0901234567">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Địa chỉ</label>
                            <input type="text" name="address" class="form-control form-control-lg rounded-pill" value="{{ old('address', $user->address) }}" placeholder="Hà Nội, Việt Nam">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Quyền hạn</label>
                            <select name="role" class="form-select form-select-lg rounded-pill">
                                <option value="customer" {{ $user->role === 'customer' ? 'selected' : '' }}>Khách hàng</option>
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Quản trị viên</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Trạng thái tài khoản</label>
                            <select name="status" class="form-select form-select-lg rounded-pill">
                                <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Hoạt động</option>
                                <option value="banned" {{ $user->status === 'banned' ? 'selected' : '' }}>Đã khóa</option>
                            </select>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-success btn-lg px-5 rounded-pill shadow">
                            <i class="bi bi-check2-all"></i> Cập nhật tài khoản
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-lg px-5 rounded-pill">
                            Hủy bỏ
                        </a>
                    </div>
                </form>

                <!-- Nút reset mật khẩu riêng -->
                <div class="text-center mt-4">
                    <form action="{{ route('admin.users.reset-password', $user) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger rounded-pill px-4"
                                onclick="return confirm('Reset mật khẩu về 12345678 cho tài khoản này?')">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset mật khẩu về 12345678
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection