<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Măm Măm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* 60-30-10: 60% nền sáng | 30% đen (sidebar, chữ) | 10% vàng/đỏ (nút hành động) */
        :root {
            --mm-black: #1A1A1A;
            --mm-bg: #F5F5F5;
            --mm-yellow: #FAC43A;
            --mm-red: #D7372B;
        }
        body { background: var(--mm-bg); }

        /* Sidebar */
        .admin-sidebar {
            width: 240px; min-height: 100vh; background: var(--mm-black);
            position: sticky; top: 0; align-self: flex-start;
        }
        .admin-sidebar .brand { color: var(--mm-yellow); font-weight: 800; }
        .admin-sidebar .nav-link { color: #bdbdbd; border-radius: .5rem; padding: .55rem .75rem; }
        .admin-sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,.08); }
        .admin-sidebar .nav-link.active { color: var(--mm-black); background: var(--mm-yellow); font-weight: 600; }

        /* Nút hành động chính (Thêm, Lưu) */
        .btn-mm-primary { background: var(--mm-yellow); color: var(--mm-black); border: none; font-weight: 600; }
        .btn-mm-primary:hover { background: #e6ae2a; color: var(--mm-black); }

        /* Bảng: header dính, hover hàng, nút icon gọn */
        .table-wrap {
            max-height: 70vh; overflow: auto; background: #fff;
            border-radius: .75rem; box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }
        .table-wrap thead th {
            position: sticky; top: 0; z-index: 1; white-space: nowrap;
            background: var(--mm-black); color: #fff;
            border-bottom: 3px solid var(--mm-yellow);
        }
        .table-wrap tbody tr { transition: background-color .15s; }
        .table-wrap tbody tr:hover td { background: #FFF6DB; }
        .table-wrap td { vertical-align: middle; }
        .btn-icon {
            width: 34px; height: 34px; padding: 0;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: .5rem;
        }

        /* Phân trang gọn */
        .pagination .page-link { padding: .25rem .6rem; font-size: .875rem; color: var(--mm-black); }
        .pagination .page-item.active .page-link { background: var(--mm-black); border-color: var(--mm-black); color: #fff; }
        .pagination .page-link:hover { background: var(--mm-yellow); border-color: var(--mm-yellow); color: var(--mm-black); }
    </style>
</head>
<body>
    <div class="d-flex">
        <aside class="admin-sidebar p-3">
            <h4 class="brand mb-0">MĂM MĂM</h4>
            <small class="text-secondary">Admin Panel</small>
            <hr class="border-secondary">
            <ul class="nav flex-column gap-1">
                <li class="nav-item"><a href="/admin" class="nav-link {{ request()->is('admin') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>Trang chủ</a></li>
                <li class="nav-item"><a href="/admin/categories" class="nav-link {{ request()->is('admin/categories*') ? 'active' : '' }}"><i class="bi bi-tags me-2"></i>Danh mục</a></li>
                <li class="nav-item"><a href="/admin/products" class="nav-link {{ request()->is('admin/products*') ? 'active' : '' }}"><i class="bi bi-egg-fried me-2"></i>Món ăn</a></li>
                <li class="nav-item"><a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}"><i class="bi bi-receipt me-2"></i>Đơn hàng</a></li>
                <li class="nav-item mt-3"><a href="/" class="nav-link text-warning"><i class="bi bi-box-arrow-up-right me-2"></i>Về trang User</a></li>
            </ul>
        </aside>

        <main class="p-4 flex-grow-1">
            @yield('content')
        </main>
    </div>
</body>
</html>