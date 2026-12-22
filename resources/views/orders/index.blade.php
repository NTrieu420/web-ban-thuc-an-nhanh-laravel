@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Đơn hàng của tôi</h2>
        <a href="{{ route('home') }}" class="btn btn-outline-primary">Tiếp tục đặt món</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center fs-5">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger text-center fs-5">{{ session('error') }}</div>
    @endif

    @if($orders->isEmpty())
        <div class="alert alert-info">Bạn chưa có đơn hàng nào. Hãy chọn món ở thực đơn nhé!</div>
    @else
        @foreach($orders as $order)
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span>
                        <strong>Đơn #{{ $loop->iteration }}</strong>
                        <span class="text-warning ms-1">(Mã đơn: #{{ $order->id }})</span>
                        <small class="text-light ms-2">({{ $order->created_at->format('d/m/Y H:i') }})</small>
                    </span>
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
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Người nhận:</strong> {{ $order->customer_name }}</div>
                        <div class="col-md-4"><strong>SĐT:</strong> {{ $order->phone }}</div>
                        <div class="col-md-4"><strong>Địa chỉ:</strong> {{ $order->address }}</div>
                    </div>

                    <table class="table table-bordered table-sm text-center align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tên món</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ number_format($item->price, 0, ',', '.') }} VNĐ</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="fw-bold">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} VNĐ</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Tổng tiền:</td>
                                <td class="text-danger fw-bold fs-5">{{ number_format($order->total, 0, ',', '.') }} VNĐ</td>
                            </tr>
                        </tfoot>
                    </table>

                    @if($order->status == 'pending')
                        <div class="text-end mt-3">
                            <form action="{{ route('orders.cancel', $order->id) }}" method="POST"
                                  onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold">
                                    Hủy đơn hàng
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    @endif
@endsection
