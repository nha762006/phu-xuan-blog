@extends('layouts.app')

@section('title', '404 - Không tìm thấy trang')

@section('content')
<div class="text-center py-5 mt-5">
    <h1 class="display-1 fw-bold text-secondary" style="opacity: 0.5;">404</h1>
    <h3 class="fw-bold text-dark mb-3">🔍 Không tìm thấy dữ liệu yêu cầu</h3>
    <p class="text-muted mx-auto mb-4" style="max-width: 500px;">
        Bài viết này không tồn tại, đã bị gỡ bỏ, hoặc đường dẫn liên kết (URL) của bạn bị sai sót trong quá trình nhập liệu.
    </p>
    <a href="{{ route('posts.index') }}" class="btn btn-primary btn-lg px-4 shadow-sm">
        Trở về trang chủ danh sách
    </a>
</div>
@endsection