@extends('layouts.app')

@section('title', '403 - Từ chối truy cập')

@section('content')
<div class="text-center py-5 mt-5">
    <h1 class="display-1 fw-bold text-danger" style="opacity: 0.5;">403</h1>
    <h3 class="fw-bold text-dark mb-3">🛑 Bạn không có quyền thực hiện hành động này</h3>
    <p class="text-muted mx-auto mb-4" style="max-width: 500px;">
        Yêu cầu truy cập của bạn bị hệ thống từ chối do không đủ thẩm quyền xác thực.
    </p>
    <div class="d-flex justify-content-center gap-2">
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4">Quay lại trang trước</a>
        <a href="{{ route('posts.index') }}" class="btn btn-primary px-4 shadow-sm">Về trang danh sách</a>
    </div>
</div>
@endsection