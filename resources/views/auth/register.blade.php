@extends('layouts.app')

@section('title', 'Đăng ký - Apple Store VN')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-light">
    <div class="card shadow-lg border-0" style="max-width: 420px; width: 100%; border-radius: 18px; overflow: hidden;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold" style="font-size: 28px;">Tạo tài khoản</h2>
                <p class="text-muted">Tham gia Apple Store VN ngay hôm nay</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
                           placeholder="Họ và tên" value="{{ old('name') }}" required style="border-radius: 12px; height: 52px;">
                    @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                           placeholder="Email" value="{{ old('email') }}" required style="border-radius: 12px; height: 52px;">
                    @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror"
                           placeholder="Mật khẩu" required style="border-radius: 12px; height: 52px;">
                    @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <input type="password" name="password_confirmation" class="form-control form-control-lg"
                           placeholder="Nhập lại mật khẩu" required style="border-radius: 12px; height: 52px;">
                </div>

                <button type="submit" class="btn btn-dark btn-lg w-100 fw-bold" style="border-radius: 12px; height: 52px;">
                    Đăng ký
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted">Đã có tài khoản?
                    <a href="{{ route('login') }}" class="text-dark fw-bold text-decoration-none">Đăng nhập</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection