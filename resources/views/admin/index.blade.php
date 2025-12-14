<!DOCTYPE html>
<html lang="vi" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apple Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #000; color: #f5f5f7; font-family: -apple-system, sans-serif; }
        .sidebar { background: rgba(28,28,30,0.95); backdrop-filter: blur(20px); }
        .card { background: rgba(255,255,255,0.08); border: none; border-radius: 18px; }
    </style>
</head>
<body>
    <div class="d-flex min-vh-100">
        <!-- Sidebar -->
        <div class="sidebar p-4" style="width: 280px;">
            <div class="text-center mb-5">
                <i class="bi bi-apple fs-1 text-white"></i>
                <h4 class="text-white mt-2">Apple Store VN</h4>
                <small>Quản trị viên</small>
            </div>
            <nav class="nav flex-column gap-3">
                <a href="{{ url('/apple-admin') }}" class="text-white nav-link active bg-white bg-opacity-10 rounded-3 py-3 px-4">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="#" class="text-white nav-link py-3 px-4 rounded-3">Sản phẩm</a>
                <a href="#" class="text-white nav-link py-3 px-4 rounded-3">Đơn hàng</a>
                <a href="{{ route('dashboard') }}" class="text-white nav-link py-3 px-4 rounded-3">
                    <i class="bi bi-box-arrow-left"></i> Về Dashboard
                </a>
            </nav>
        </div>

        <!-- Main -->
        <div class="flex-fill p-5">
            <h1 class="display-5 mb-4">Chào mừng Admin {{ auth()->user()->name }}</h1>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card p-4 text-center">
                        <h2 class="text-primary">89</h2>
                        <p>Tổng sản phẩm</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-4 text-center">
                        <h2 class="text-success">156</h2>
                        <p>Đơn hàng hôm nay</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>