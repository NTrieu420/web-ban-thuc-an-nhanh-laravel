@extends('layouts.admin')

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold mb-0">Quản lý Đơn hàng</h3>
        <small class="text-secondary">Tổng {{ $orders->total() }} đơn hàng</small>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-wrap">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã Đơn</th>
                    <th>Khách Hàng</th>
                    <th class="text-end">Tổng Tiền</th>
                    <th class="text-center">Trạng Thái</th>
                    <th>Ngày Đặt</th>
                    <th class="text-center">Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="text-secondary">{{ $orders->firstItem() + $loop->index }}</td>
                        <td class="text-secondary">#{{ $order->id }}</td>
                        <td class="fw-semibold">{{ $order->user->name ?? $order->customer_name }}</td>
                        <td class="text-end fw-bold" style="color:var(--mm-red)">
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
                    <tr><td colspan="7" class="text-center text-secondary py-4">Chưa có đơn hàng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end mt-3">
        {{ $orders->links() }}
    </div>
@endsection