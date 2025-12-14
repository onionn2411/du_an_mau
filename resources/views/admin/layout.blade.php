<!DOCTYPE html>
<html lang="vi" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin • Apple Store VN')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-dark text-light">
    <div class="d-flex min-vh-100">
        <!-- Sidebar -->
        <div class="sidebar p-4 border-end border-secondary">
            <div class="text-center mb-5">
                <i class="bi bi-apple fs-1"></i>
                <h4 class="mt-2">Apple Store VN</h4>
                <small>Quản trị viên</small>
            </div>
            <nav class="nav flex-column gap-2">
                <a href="{{ route('admin.dashboard') }}" class="nav-link text-white px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.categories.index') }}" class="nav-link text-white px-3 py-2 {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    Danh mục
                </a>
                <a href="{{ route('admin.products.index') }}" class="nav-link text-white px-3 py-2 {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    Sản phẩm
                </a>
                <a href="{{ route('admin.users.index') }}" class="nav-link text-white px-3 py-2 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    Tài khoản
                </a>
                <a href="{{ route('admin.orders.index') }}" class="nav-link text-white px-3 py-2 {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    Đơn hàng
                </a>
            </nav>
            <!-- NÚT ĐĂNG XUẤT Ở CUỐI SIDEBAR -->
            <div class="logout-btn mt-auto">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 rounded-pill py-2 fw-medium">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Đăng xuất
                    </button>
                </form>
            </div>
        </div>

        <!-- Main content -->
        <div class="flex-fill p-4 p-md-5">
            <!-- Ô TÌM KIẾM CHUNG CHO TẤT CẢ TRANG ADMIN -->
            <div class="mb-4">
                <form action="" method="GET" class="d-flex">
                    <div class="input-group input-group-lg" style="max-width: 500px;">
                        <span class="input-group-text bg-transparent border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="search" class="form-control bg-transparent border-start-0 text-white" 
                            placeholder="Tìm kiếm nhanh (tên, email, mã đơn...)" 
                            value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary d-none">Tìm</button>
                    </div>
                    @if(request('search'))
                        <a href="{{ request()->url() }}" class="btn btn-outline-secondary ms-3">
                            <i class="bi bi-x-lg"></i> Xóa bộ lọc
                        </a>
                    @endif
                </form>
            </div>
            @yield('content')
        </div>
    </div>
@stack('scripts')
</body>
</html>