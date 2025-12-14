@extends('layouts.app')

@section('title', 'Đăng nhập - Apple Store VN')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-light">
    <div class="card shadow-lg border-0" style="max-width: 420px; width: 100%; border-radius: 18px; overflow: hidden;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold" style="font-size: 28px;">Đăng nhập</h2>
                <p class="text-muted">Chào mừng quay lại Apple Store VN</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                           placeholder="Email" value="{{ old('email') }}" required autofocus style="border-radius: 12px; height: 52px;">
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror"
                           placeholder="Mật khẩu" required style="border-radius: 12px; height: 52px;">
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label text-muted" for="remember">Ghi nhớ</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="text-decoration-none small">Quên mật khẩu?</a>
                </div>

                <button type="submit" class="btn btn-dark btn-lg w-100 fw-bold" style="border-radius: 12px; height: 52px;">
                    Đăng nhập
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted">Chưa có tài khoản?
                    <a href="{{ route('register') }}" class="text-dark fw-bold text-decoration-none">Đăng ký ngay</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection