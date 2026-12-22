@extends('layouts.app')
    @section('content')
    <h2 class="mb-4">Giỏ hàng của bạn</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger text-center fs-5">{{ session('error') }}</div>
    @endif

    @if(session('cart'))
        <table class="table table-bordered text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên món</th>
                    <th>Số lượng</th>
                    <th>Giá</th>
                    <th>Thành tiền</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0 @endphp
                @foreach(session('cart') as $id => $details)
                    @php $total += $details['price'] * $details['quantity'] @endphp
                    <tr>
                        <td>
                            @if(!empty($details['image']))
                                <img src="{{ asset($details['image']) }}" width="80" class="img-thumbnail" alt="{{ $details['name'] }}">
                            @else
                                <img src="https://via.placeholder.com/80x60?text=No+Image" width="80" class="img-thumbnail" alt="No Image">
                            @endif
                        </td>
                        <td>{{ $details['name'] }}</td>
                        <td>
                            <div class="d-flex justify-content-center align-items-center gap-2">
                                <form action="{{ route('cart.update') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <input type="hidden" name="action" value="decrease">
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">-</button>
                                </form>
                                <span class="fw-bold px-2">{{ $details['quantity'] }}</span>
                                <form action="{{ route('cart.update') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <input type="hidden" name="action" value="increase">
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">+</button>
                                </form>
                            </div>
                        </td>
                        <td>{{ number_format($details['price'], 0, ',', '.') }} VNĐ</td>
                        <td>{{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }} VNĐ</td>
                        <td>
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <button class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="text-end mb-3">
            <h4>Tổng tiền: <span class="text-danger">{{ number_format($total, 0, ',', '.') }} VNĐ</span></h4>
        </div>

        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-dark text-white fw-bold">
                Thông tin giao hàng
            </div>
            <div class="card-body">
                <form action="{{ route('checkout') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="customer_name" class="form-label fw-bold">Họ và tên người nhận</label>
                            <input type="text" name="customer_name" id="customer_name"
                                class="form-control @error('customer_name') is-invalid @enderror"
                                value="{{ old('customer_name', Auth::user()->name) }}" required>
                            @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label fw-bold">Số điện thoại</label>
                            <input type="text" name="phone" id="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', Auth::user()->phone) }}" placeholder="Ví dụ: 0912345678" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label fw-bold">Địa chỉ giao hàng</label>
                        <textarea name="address" id="address" rows="2"
                            class="form-control @error('address') is-invalid @enderror"
                            placeholder="Nhập số nhà, tên đường, phường/xã..." required>{{ old('address', Auth::user()->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-success btn-lg fw-bold">Xác nhận Đặt Hàng</button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="alert alert-info">Giỏ hàng của bạn đang trống!</div>
        <a href="{{ url('/') }}" class="btn btn-primary">Tiếp tục mua sắm</a>
    @endif
@endsection