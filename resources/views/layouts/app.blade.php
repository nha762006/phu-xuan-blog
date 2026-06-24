<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Phu Xuan Blog')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
    </style>
</head>
<body>

    {{-- NAVBAR CHUNG --}}
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-2" style="background: #1B2A4A;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('posts.index') }}">🎯 Phu Xuan Blog</a>
            <div class="navbar-nav ms-auto gap-2">
                <a class="nav-link text-white-50" href="{{ route('posts.index') }}">Danh sách bài viết</a>
                <a class="btn btn-sm btn-light d-flex align-items-center fw-bold text-dark px-3" href="{{ route('posts.create') }}">+ Tạo mới</a>
            </div>
        </div>
    </nav>

    {{-- CONTAINER CHÍNH --}}
    <div class="container mt-4">
        
        {{-- Nhúng bộ thông báo Flash Messages --}}
        @include('partials.flash-messages')

        {{-- Nội dung thay đổi của từng trang con --}}
        @yield('content')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- JAVASCRIPT: Auto-dismiss sau 5 giây + Đóng bằng phím ESC --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Tự động đóng sau 5000ms (5 giây)
            document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
                setTimeout(function () {
                    let bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    if (bsAlert) bsAlert.close();
                }, 5000);
            });

            // 2. Nhấn phím Escape (ESC) để đóng thông báo ngay lập tức
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
                        let bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                        if (bsAlert) bsAlert.close();
                    });
                }
            });
        });
    </script>

    {{-- Nhúng script riêng biệt từ các trang con nếu có --}}
    @stack('scripts')
</body>
</html>