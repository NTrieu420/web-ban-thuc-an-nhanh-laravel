@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Quản lý Danh mục</h3>
            <small class="text-secondary">Tổng {{ $categories->total() }} danh mục</small>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-mm-primary">
            <i class="bi bi-plus-lg me-1"></i>Thêm Danh Mục
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="table-wrap">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên Danh Mục</th>
                    <th>Mô Tả</th>
                    <th class="text-center">Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td class="text-secondary">{{ $categories->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $category->name }}</td>
                        <td class="text-secondary">{{ $category->description ?: '—' }}</td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                   class="btn btn-outline-dark btn-icon" title="Sửa" aria-label="Sửa">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-icon" title="Xóa" aria-label="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-4">Chưa có danh mục nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end mt-3">
        {{ $categories->links() }}
    </div>
@endsection