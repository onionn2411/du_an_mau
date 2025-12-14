@extends('layouts.app')
@section('title', 'Tài khoản của tôi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-9">

            <!-- Header chào mừng -->
            <div class="text-center mb-5">
                <div class="avatar-circle mb-3">
                    <i class="bi bi-person-circle fs-1 text-secondary"></i>
                </div>
                <h2 class="fw-bold">Xin chào, {{ auth()->user()->name }}!</h2>
                <p class="text-muted">Quản lý thông tin cá nhân và bảo mật tài khoản</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row g-4">

                <!-- Thông tin cá nhân -->
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm" style="border-radius:20px; overflow:hidden;">
                        <div class="card-header bg-dark text-white py-4">
                            <h4 class="mb-0"><i class="bi bi-person-badge me-2"></i> Thông tin cá nhân</h4>
                        </div>
                        <div class="card-body p-5">
                            <form action="{{ route('profile.update') }}" method="POST">
                                @csrf @method('PUT')

                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Họ và tên</label>
                                        <input type="text" name="name" class="form-control form-control-lg rounded-pill" 
                                               value="{{ old('name', auth()->user()->name) }}" required>
                                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                            <input type="email" name="email" class="form-control form-control-lg rounded-pill" 
                                                   value="{{ old('email', auth()->user()->email) }}" required>
                                        </div>
                                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Số điện thoại</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="bi bi-phone"></i></span>
                                            <input type="text" name="phone" class="form-control form-control-lg rounded-pill" 
                                                   value="{{ old('phone', auth()->user()->phone) }}" placeholder="Ví dụ: 0901234567">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Địa chỉ giao hàng mặc định</label>
                                        <input type="text" name="address" class="form-control form-control-lg rounded-pill" 
                                               value="{{ old('address', auth()->user()->address) }}" placeholder="Số nhà, đường, phường/xã...">
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-dark btn-lg px-5 rounded-pill shadow">
                                        <i class="bi bi-check2 me-2"></i> Cập nhật thông tin
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Đổi mật khẩu -->
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm" style="border-radius:20px; overflow:hidden;">
                        <div class="card-header bg-gradient text-white py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <h4 class="mb-0"><i class="bi bi-shield-lock me-2"></i> Đổi mật khẩu</h4>
                        </div>
                        <div class="card-body p-5">
                            <form action="{{ route('profile.password.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="row g-4">
                                    <div class="col-md-12">
                                        <label class="form-label fw-bold">Mật khẩu hiện tại</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                            <input type="password" name="current_password" class="form-control form-control-lg rounded-pill" required>
                                        </div>
                                        @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Mật khẩu mới</label>
                                        <input type="password" name="password" class="form-control form-control-lg rounded-pill" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Nhập lại mật khẩu mới</label>
                                        <input type="password" name="password_confirmation" class="form-control form-control-lg rounded-pill" required>
                                    </div>
                                </div>

                                @error('password')
                                    <div class="alert alert-danger mt-3">{{ $message }}</div>
                                @enderror

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-gradient btn-lg px-5 rounded-pill shadow" 
                                            style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:white;">
                                        <i class="bi bi-shield-check me-2"></i> Cập nhật mật khẩu
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
</div>

<style>
    .avatar-circle {
        width: 100px;
        height: 100px;
        background: #f1f1f1;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 4px solid #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .btn-gradient {
        transition: all 0.3s;
    }
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }
</style>
@endsection