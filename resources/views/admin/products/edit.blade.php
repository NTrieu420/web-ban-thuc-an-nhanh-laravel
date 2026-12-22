@extends('layouts.admin')

@section('content')
    <h2>Cập Nhật Món Ăn</h2>
    
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Tên Món</label>
            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
        </div>
        <div class="mb-3">
            <label>Danh Mục</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Giá Bán (VNĐ)</label>
            <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
        </div>
        <div class="mb-3">
            <label>Hình Ảnh Hiện Tại</label><br>
            @if($product->image)
                <img src="{{ asset($product->image) }}" width="150" class="mb-2 img-thumbnail">
            @else
                <p>Chưa có ảnh</p>
            @endif
            <input type="file" name="image" class="form-control mt-2">
            <small class="text-muted">Bỏ trống nếu không muốn đổi ảnh.</small>
        </div>
        <div class="mb-3">
            <label>Mô Tả</label>
            <textarea name="description" class="form-control" rows="3">{{ $product->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Cập Nhật</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Quay Lại</a>
    </form>
@endsection