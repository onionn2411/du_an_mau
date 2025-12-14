<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background:#f8f9fa; font-family:-apple-system,system-ui,sans-serif; }
        .sidebar { position:fixed; top:0; left:0; height:100vh; width:250px; background:#1e1e2d; padding-top:20px; z-index:1000; }
        .sidebar a { color:#b3b3c2; padding:12px 20px; display:block; }
        .sidebar a:hover, .sidebar a.active { background:#0071e3; color:white; }
        .content { margin-left:250px; padding:20px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="text-center mb-4">
            <h4 class="text-white">Apple Admin</h4>
        </div>
        <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="/admin/products" class="{{ request()->is('admin/products*') ? 'active' : '' }}"><i class="bi bi-box"></i> Sản phẩm</a>
        <a href="/admin/orders" class="{{ request()->is('admin/orders*') ? 'active' : '' }}"><i class="bi bi-cart"></i> Đơn hàng</a>
        <a href="/admin/users" class="{{ request()->is('admin/users*') ? 'active' : '' }}"><i class="bi bi-people"></i> Người dùng</a>
        <a href="/admin/categories" class="{{ request()->is('admin/categories*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Danh mục</a>
        <hr class="text-white-50">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link text-white w-100 text-start"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
        </form>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>