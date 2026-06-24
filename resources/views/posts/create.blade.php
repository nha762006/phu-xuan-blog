@extends('layouts.app')

@section('title', 'Tạo bài viết mới')

@section('content')
<div class="container mt-4" style="max-width: 760px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark mb-0">✏️ Tạo bài viết mới</h2>
        <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">
            ← Quay lại danh sách
        </a>
    </div>

    {{-- ① HIỂN THỊ TẤT CẢ LỖI (Tổng hợp ở đầu form) --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <strong>⚠ Vui lòng kiểm tra lại các trường sau:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('posts.store') }}">
                @csrf

                {{-- ② FIELD: Title --}}
                <div class="mb-4">
                    <label for="title" class="form-label fw-bold">
                        Tiêu đề bài viết <span class="text-danger">*</span>
                    </label>
                    {{-- Class 'is-invalid' tự động kích hoạt viền đỏ khi có lỗi --}}
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="Ví dụ: Hướng dẫn cài đặt Laravel 10..."
                    >
                    {{-- ③ HIỂN THỊ LỖI DƯỚI FIELD TITLE --}}
                    @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                    <div class="form-text text-muted">
                        Tối thiểu 5 ký tự, tối đa 255 ký tự.
                    </div>
                </div>

                {{-- ④ FIELD: Content --}}
                <div class="mb-4">
                    <label for="content" class="form-label fw-bold">
                        Nội dung <span class="text-danger">*</span>
                    </label>
                    <textarea
                        id="content"
                        name="content"
                        rows="8"
                        class="form-control @error('content') is-invalid @enderror"
                        placeholder="Nhập nội dung bài viết..."
                    >{{ old('content') }}</textarea>
                    
                    {{-- HIỂN THỊ LỖI DƯỚI FIELD CONTENT --}}
                    @error('content')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                    <div class="form-text text-muted">Tối thiểu 10 ký tự.</div>
                </div>

                <hr class="text-muted">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">
                        💾 Lưu bài viết
                    </button>
                    <a href="{{ route('posts.index') }}" class="btn btn-light border">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection