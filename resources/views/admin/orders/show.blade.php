@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Chi Tiết Đơn Hàng #{{ $order->id }}</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Quay Lại</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">Thông tin khách hàng</div>
                <div class="card-body">
                    <p><strong>Người đặt:</strong> {{ $order->user->name ?? $order->customer_name }} (ID: {{ $order->user_id }})</p>
                    <p><strong>Số điện thoại:</strong> {{ $order->phone }}</p>
                    <p><strong>Địa chỉ:</strong> {{ $order->address }}</p>
                    <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-success text-white">Cập nhật trạng thái</div>
                <div class="card-body">
                    @if($order->status == 'cancelled' || $order->status == 'completed')
                        <div class="alert alert-secondary text-center py-4 mb-0">
                            <h5 class="mb-0">Đơn hàng đã {{ $order->status == 'cancelled' ? 'bị hủy' : 'hoàn thành' }}</h5>
                            <small>Không thể thay đổi trạng thái nữa!</small>
                        </div>
                    @else
                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="status" class="form-select mb-3">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Chờ xử lý (Pending)</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Đang giao (Processing)</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Hoàn thành (Completed)</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Đã hủy (Cancelled)</option>
                            </select>
                            <button type="submit" class="btn btn-primary w-100">Cập Nhật</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <h4>Danh sách món ăn đã mua</h4>
    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>Hình ảnh</th>
                <th>Tên món</th>
                <th>Đơn giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>
                    @if($item->product && $item->product->image)
                        <img src="{{ asset($item->product->image) }}" width="60" class="img-thumbnail">
                    @endif
                </td>
                <td>{{ $item->product_name }}</td>
                <td>{{ number_format($item->price, 0, ',', '.') }} VNĐ</td>
                <td>{{ $item->quantity }}</td>
                <td class="fw-bold">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} VNĐ</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-end fw-bold">Tổng cộng:</td>
                <td class="text-danger fw-bold fs-5">{{ number_format($order->total, 0, ',', '.') }} VNĐ</td>
            </tr>
        </tfoot>
    </table>
@endsection