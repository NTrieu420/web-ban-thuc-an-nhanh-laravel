@extends('layouts.app') <!-- Kế thừa từ layouts.app -->

@section('content') <!-- Bắt đầu phần nội dung chính -->
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center">
                <h4>Đăng Nhập</h4>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Mật khẩu</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Đăng Nhập</button>
                </form>

                <hr class="my-3">

                <a href="{{ route('auth.google') }}" class="btn btn-outline-danger w-100 fw-semibold">
                    Đăng nhập bằng Google
                </a>
            </div>
        </div>
    </div>
</div>
@endsection