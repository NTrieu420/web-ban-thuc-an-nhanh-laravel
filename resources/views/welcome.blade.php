@extends('layouts.app')

@section('content')

    @if(session('success'))
        <div class="alert alert-success text-center fs-5">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger text-center fs-5">{{ session('error') }}</div>
    @endif

    {{--Khối banner theo tỉ lệ vàng (61.8% : 38.2%) cái này để cho đẹp thôi chứ khả năng chắc BỎ--}}
    <section class="mm-golden mb-5">
        <div class="mm-hero p-4 p-md-5">
            <span class="badge bg-warning text-dark mb-3">Mới hôm nay</span>
            <h1 class="fw-bold display-5 text-white">Gà giòn rụm,<br>burger nóng hổi</h1>
            <p class="text-secondary mb-4">Nguyên liệu tươi mỗi ngày, giao hàng siêu tốc trong khu vực của bạn.</p>
            <a href="#thuc-don" class="btn btn-mm-cta btn-lg align-self-start">Xem thực đơn</a>
        </div>
        <aside class="mm-promo p-4 d-flex flex-column justify-content-center">
            <h2 class="h4 fw-bold mb-2">Combo hôm nay</h2>
            <p class="mb-3">Burger + khoai tây chiên + nước ngọt, chỉ với giá ưu đãi.</p>
            <span class="fs-3 fw-bold">59.000 VNĐ</span>
        </aside>
    </section>

    {{-- ===== Khối thực đơn: cột món ăn (61.8%) + sidebar danh mục (38.2%) ===== --}}
    <div class="mm-golden">
        <div>
            <h2 id="thuc-don" class="fw-bold mb-4">
                @if($activeCategory && $products->first())
                    {{ $products->first()->category->name }}
                @else
                    Thực đơn
                @endif
            </h2>

            <div class="row row-cols-2 row-cols-md-3 g-4">
                @forelse($products as $product)
                    <div class="col">
                        <article class="mm-card">
                            <div class="mm-card-img">
                                <a href="{{ route('product.show', $product->id) }}">
                                    @if($product->image)
                                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" loading="lazy">
                                    @else
                                        <div class="mm-card-noimg"><i class="bi bi-image"></i></div>
                                    @endif
                                </a>
                                <span class="mm-badge">{{ $product->category->name ?? 'Món mới' }}</span>
                            </div>

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <h3 class="h6 fw-bold mb-1 text-truncate" title="{{ $product->name }}">
                                    <a href="{{ route('product.show', $product->id) }}" class="mm-link">{{ $product->name }}</a>
                                </h3>
                                <p class="small text-secondary mb-3">{{ Str::limit($product->description, 60) }}</p>

                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <span class="mm-price">{{ number_format($product->price, 0, ',', '.') }} VNĐ</span>
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-mm-cta btn-sm">
                                            <i class="bi bi-bag-plus"></i> Thêm
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <p class="text-secondary">Chưa có món ăn nào trong danh mục này.</p>
                @endforelse
            </div>
        </div>

        {{-- Sidebar dính theo khi cuộn: bấm vào danh mục để lọc món thật sự --}}
        <aside class="mm-sticky">
            <div class="mm-promo p-4">
                <h3 class="h5 fw-bold mb-3">Danh mục</h3>
                <div class="list-group list-group-flush">
                    <a href="{{ route('home') }}#thuc-don"
                       class="list-group-item list-group-item-action bg-transparent {{ !$activeCategory ? 'fw-bold' : '' }}"
                       style="{{ !$activeCategory ? 'background:rgba(0,0,0,.08) !important;' : '' }}">
                        Tất cả món ăn
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('home', ['category' => $category->id]) }}#thuc-don"
                           class="list-group-item list-group-item-action bg-transparent {{ $activeCategory == $category->id ? 'fw-bold' : '' }}"
                           style="{{ $activeCategory == $category->id ? 'background:rgba(0,0,0,.08) !important;' : '' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>

@endsection