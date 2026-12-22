<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Măm Măm - Đồ Ăn Nhanh</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <!-- Bootstrap 5 CSS + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ===== Bảng màu thương hiệu Măm Măm (quy tắc 60-30-10) ===== */
        :root {
            --mm-black: #1A1A1A;   /* 30%: navbar, footer, tiêu đề, banner */
            --mm-cream: #FFF8EC;   /* 60%: nền trang */
            --mm-yellow: #FAC43A;  /* 10%: điểm nhấn, khuyến mãi */
            --mm-red: #D7372B;     /* 10%: nút hành động, giá tiền */
        }

        body { background: var(--mm-cream); }

        /* Navbar dùng màu đen thương hiệu thay vì đỏ mặc định của Bootstrap */
        .mm-nav { background: var(--mm-black) !important; }
        .mm-nav .navbar-brand img { height: 36px; }

        /* ===== Bố cục theo tỉ lệ vàng (61.8% : 38.2%) ===== */
        /* Dùng CSS Grid vì lưới 12 cột của Bootstrap không chia được tỉ lệ này */
        .mm-golden {
            display: grid;
            grid-template-columns: 1.618fr 1fr;
            gap: 1.5rem;
        }
        .mm-sticky { position: sticky; top: 1rem; align-self: start; }
        @media (max-width: 767.98px) {
            .mm-golden { grid-template-columns: 1fr; }
            .mm-sticky { position: static; }
        }

        .mm-hero {
            background: var(--mm-black);
            color: #fff;
            border-radius: 1.25rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .mm-promo {
            background: var(--mm-yellow);
            color: var(--mm-black);
            border-radius: 1.25rem;
        }

        /* Nút hành động chính (CTA) màu đỏ thương hiệu */
        .btn-mm-cta {
            background: var(--mm-red);
            color: #fff;
            border: none;
            font-weight: 700;
            border-radius: 999px;
            padding: .45rem 1.1rem;
        }
        .btn-mm-cta:hover { background: #b92d22; color: #fff; }

        /* ===== Thẻ món ăn ===== */
        .mm-card {
            background: #fff;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
            transition: transform .2s ease, box-shadow .2s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .mm-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,.14);
        }
        .mm-card-img { position: relative; aspect-ratio: 4 / 3; background: #f3efe6; }
        .mm-card-img img { width: 100%; height: 100%; object-fit: cover; }
        .mm-card-noimg {
            height: 100%; display: flex; align-items: center; justify-content: center;
            font-size: 2rem; color: #bbb;
        }
        .mm-badge {
            position: absolute; top: .6rem; left: .6rem;
            background: var(--mm-black); color: var(--mm-yellow);
            font-size: .75rem; font-weight: 700;
            padding: .2rem .65rem; border-radius: 999px;
        }
        .mm-price { font-weight: 800; color: var(--mm-red); font-size: 1.1rem; }
        .mm-link { color: var(--mm-black); text-decoration: none; }
        .mm-link:hover { color: var(--mm-red); }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Thanh Menu (Header) -->
    <nav class="navbar navbar-expand-lg navbar-dark mm-nav shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ asset('images/mammam-icon.png') }}" alt="Măm Măm">
                <img src="{{ asset('images/mammam-wordmark.png') }}" alt="Măm Măm" style="height:22px;filter:invert(1);">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white fw-semibold" href="{{ route('home') }}">Thực đơn</a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    @auth
                        <li class="nav-item"><span class="nav-link text-white">Chào, {{ Auth::user()->name }}</span></li>
                        @if(Auth::user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link text-warning fw-bold" href="{{ route('admin.dashboard') }}">Quản trị</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link text-white fw-bold" href="{{ route('cart.index') }}">
                                Giỏ hàng ({{ count(session('cart', [])) }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('orders.index') }}">Đơn hàng của tôi</a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm mt-1 mt-lg-0">Đăng xuất</button>
                            </form>
                        </li>
                    @endauth
                    @guest
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('login') }}">Đăng nhập</a></li>
                        <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ route('register') }}">Đăng ký</a></li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Nội dung chính -->
    <main class="container my-5 flex-grow-1">
        @yield('content')
    </main>

    <!-- Chân trang (Footer) -->
    <footer class="bg-dark text-light pt-4 pb-3 mt-auto">
        <div class="container">
            <div class="row gy-3">
                <div class="col-md-4">
                    <h5 class="fw-bold text-warning">MĂM MĂM FAST FOOD</h5>
                    <p class="small text-secondary mb-0">
                        Thức ăn nhanh nóng hổi, gà giòn rụm, burger thơm ngon và đồ uống mát lạnh. Giao hàng nhanh chóng mỗi ngày.
                    </p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold text-uppercase">Liên kết nhanh</h6>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-1"><a href="{{ route('home') }}" class="text-decoration-none text-secondary">Thực đơn món ăn</a></li>
                        <li class="mb-1"><a href="{{ route('cart.index') }}" class="text-decoration-none text-secondary">Giỏ hàng của bạn</a></li>
                        <li><a href="{{ route('orders.index') }}" class="text-decoration-none text-secondary">Đơn hàng - Xem tình trạng đơn hàng của bạn</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold text-uppercase">Liên hệ</h6>
                    <p class="small text-secondary mb-1">Địa chỉ: 26 Nguyễn Thị Nghĩa, Phường Bến Thành, Quận 1, TP. Hồ Chí Minh</p>
                    <p class="small text-secondary mb-1">Tọa độ (Lat, Lng): 10.7715, 106.6933</p>
                    <p class="small text-secondary mb-1">Giờ mở cửa: 09:00 - 22:00 (Hàng ngày)</p>
                    <p class="small text-secondary mb-0">Hotline: 1900 1234</p>
                </div>
            </div>
            <hr class="border-secondary my-3">
            <div class="text-center small text-secondary">
                &copy; 2026 Măm Măm Fast Food - Đồ án chuyên ngành
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>