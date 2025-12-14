<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Apple Store VN')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- THÊM BOOTSTRAP ICONS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body { 
            margin:0; 
            background:#fafafa; 
            font-family:-apple-system,system-ui,sans-serif; 
        }
        .navbar-main {
            height:48px;
            background:rgba(255,255,255,0.95);
            backdrop-filter:blur(20px);
            border-bottom:1px solid #d2d2d7;
            position:fixed;
            top:0;
            left:0;
            right:0;
            z-index:1030;
        }
        .nav-link {
            color:#1d1d1f;
            font-size:14px;
            font-weight:500;
            opacity:0.88;
            transition:opacity .2s;
        }
        .nav-link:hover { opacity:1; }
        .search-form input {
            background:#f5f5f7;
            border:none;
            border-radius:10px;
            height:32px;
            padding-left:36px;
            font-size:14px;
            width:180px;
        }
        .search-form i {
            position:absolute;
            left:12px;
            top:50%;
            transform:translateY(-50%);
            color:#86868b;
        }
        /* FIX CHÍNH: Đẩy nội dung xuống dưới navbar */
        main {
            padding-top: 68px !important;
            min-height: calc(100vh - 100px);
        }
    </style>
</head>
<body>

<!-- NAVBAR APPLE STYLE -->
<nav class="navbar-main navbar navbar-expand navbar-light">
    <div class="container-fluid d-flex align-items-center justify-content-between px-4">

        <a class="navbar-brand fs-3 fw-bold" href="{{ route('home') }}">Apple</a>

        <ul class="navbar-nav d-none d-lg-flex gap-4">
            <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}?category=iphone">iPhone</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}?category=ipad">iPad</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}?category=mac">Mac</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}?category=watch">Watch</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}?category=airpods">AirPods</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}?category=phu-kien">Phụ kiện</a></li>
        </ul>

        <div class="d-flex align-items-center gap-4">

            <form action="{{ route('search') }}" method="GET" class="position-relative d-none d-md-block">
                <i class="bi bi-search"></i>
                <input type="text" name="q" placeholder="Tìm kiếm..." class="search-form" value="{{ request('q') }}">
            </form>

            <a href="{{ route('cart.index') }}" class="nav-link position-relative">
                <i class="bi bi-bag fs-5"></i>
                @if(session('cart') && collect(session('cart'))->sum('quantity') > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:10px;">
                        {{ collect(session('cart'))->sum('quantity') }}
                    </span>
                @endif
            </a>

            @auth
                <div class="dropdown">
                    <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" id="userDropdown" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-4"></i>
                        <span class="d-none d-xl-inline">{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="border-radius:12px; width: 260px;">
                        <li>
                            <div class="px-3 py-2 border-bottom">
                                <div class="fw-bold">{{ auth()->user()->name }}</div>
                                <small class="text-muted">{{ auth()->user()->email }}</small>
                            </div>
                        </li>

                        <li><a class="dropdown-item py-3" href="{{ route('profile.index') }}">
                            <i class="bi bi-person me-3"></i> Tài khoản của tôi
                        </a></li>

                        <li><a class="dropdown-item py-3" href="{{ route('profile.orders') }}">
                            <i class="bi bi-truck me-3"></i> Đơn hàng của tôi
                        </a></li>

                        @if(auth()->user()->role === 'admin')
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-3 text-primary" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-3"></i> Quản trị hệ thống
                            </a></li>
                        @endif

                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item py-3 text-danger">
                                    <i class="bi bi-box-arrow-right me-3"></i> Đăng xuất
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}" class="nav-link">
                    <i class="bi bi-person fs-5"></i>
                </a>
            @endauth
        </div>
    </div>
</nav>

<!-- NỘI DUNG CHÍNH -->
<main>
    @yield('content')
</main>

<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0">© {{ date('Y') }} Apple Store VN. All rights reserved.</p>
    </div>
</footer>

</body>
</html>