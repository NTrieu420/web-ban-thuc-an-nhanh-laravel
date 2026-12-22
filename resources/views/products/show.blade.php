@extends('layouts.app')

@section('content')
    @if(session('success'))
        <div class="alert alert-success text-center fs-5">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">&larr; Quay lại thực đơn</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="row g-0">
            <div class="col-md-5">
                @if($product->image)
                    <img src="{{ asset($product->image) }}" class="img-fluid rounded-start w-100" alt="{{ $product->name }}" style="height: 360px; object-fit: cover;">
                @else
                    <img src="https://via.placeholder.com/500x360?text=No+Image" class="img-fluid rounded-start w-100" alt="No Image">
                @endif
            </div>
            <div class="col-md-7">
                <div class="card-body d-flex flex-column h-100 p-4">
                    <span class="badge bg-warning text-dark align-self-start mb-2">
                        {{ $product->category->name ?? 'Chưa phân loại' }}
                    </span>
                    <h2 class="card-title fw-bold mb-3">{{ $product->name }}</h2>
                    <h4 class="text-danger fw-bold mb-3">{{ number_format($product->price, 0, ',', '.') }} VNĐ</h4>

                    <p class="card-text text-muted mb-4">
                        {{ $product->description ?: 'Chưa có mô tả cho món ăn này.' }}
                    </p>

                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto">
                        @csrf
                        <div class="d-flex align-items-center gap-2 mb-3" style="max-width: 200px;">
                            <label for="quantity" class="form-label mb-0 fw-bold">Số lượng:</label>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="50" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-danger btn-lg fw-bold px-4">
                            Thêm vào giỏ hàng
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
