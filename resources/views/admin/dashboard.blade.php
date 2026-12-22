@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Thống kê tổng quan</h3>
            <small class="text-secondary">Chào mừng Admin đến với hệ thống quản lý Măm Măm</small>
        </div>
    </div>

    {{-- 4 thẻ KPI --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: .75rem;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-secondary d-block">Doanh thu (Hoàn thành)</small>
                        <h4 class="fw-bold mb-0 mt-1" style="color: var(--mm-red);">
                            {{ number_format($totalRevenue, 0, ',', '.') }} đ
                        </h4>
                    </div>
                    <div class="rounded-3 p-3" style="background: #FFF6DB; color: var(--mm-black);">
                        <i class="bi bi-cash-stack fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: .75rem;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-secondary d-block">Tổng đơn hàng</small>
                        <h4 class="fw-bold mb-0 mt-1">{{ $totalOrders }}</h4>
                        <small class="fw-semibold" style="color: #B45309;">{{ $pendingOrders }} đơn chờ xử lý</small>
                    </div>
                    <div class="rounded-3 p-3" style="background: #FFF6DB; color: var(--mm-black);">
                        <i class="bi bi-receipt fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: .75rem;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-secondary d-block">Tổng món ăn</small>
                        <h4 class="fw-bold mb-0 mt-1">{{ $totalProducts }}</h4>
                    </div>
                    <div class="rounded-3 p-3" style="background: #FFF6DB; color: var(--mm-black);">
                        <i class="bi bi-egg-fried fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: .75rem;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-secondary d-block">Khách hàng</small>
                        <h4 class="fw-bold mb-0 mt-1">{{ $totalUsers }}</h4>
                    </div>
                    <div class="rounded-3 p-3" style="background: #FFF6DB; color: var(--mm-black);">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Biểu đồ doanh thu 7 ngày gần nhất --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: .75rem;">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Doanh thu 7 ngày gần nhất</h5>
            <div style="height: 300px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    {{-- 5 đơn hàng mới nhất --}}
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="fw-bold mb-0">Đơn hàng mới nhất</h5>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-mm-primary">Xem tất cả</a>
    </div>
    <div class="table-wrap">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>Mã Đơn</th>
                    <th>Khách Hàng</th>
                    <th class="text-end">Tổng Tiền</th>
                    <th class="text-center">Trạng Thái</th>
                    <th>Ngày Đặt</th>
                    <th class="text-center">Xem</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td class="text-secondary">#{{ $order->id }}</td>
                        <td class="fw-semibold">{{ $order->user->name ?? $order->customer_name }}</td>
                        <td class="text-end fw-bold" style="color: var(--mm-red);">
                            {{ number_format($order->total, 0, ',', '.') }} VNĐ
                        </td>
                        <td class="text-center">
                            @if($order->status == 'pending')
                                <span class="badge bg-warning text-dark">Chờ xử lý</span>
                            @elseif($order->status == 'processing')
                                <span class="badge bg-info text-dark">Đang giao</span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success">Hoàn thành</span>
                            @elseif($order->status == 'cancelled')
                                <span class="badge bg-danger">Đã hủy</span>
                            @else
                                <span class="badge bg-secondary">{{ $order->status }}</span>
                            @endif
                        </td>
                        <td class="text-secondary">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                               class="btn btn-outline-dark btn-icon" title="Xem chi tiết" aria-label="Xem chi tiết">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Chưa có đơn hàng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('revenueChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: @json($revenues),
                    backgroundColor: '#FAC43A',
                    borderColor: '#D7372B',
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('vi-VN') + ' đ';
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection
