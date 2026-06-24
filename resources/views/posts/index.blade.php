@extends('layouts.app') {{-- Hoặc layout chung mà dự án bạn đang dùng --}}

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">✨ Phu Xuan Blog - Danh Sách Bài Viết</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">+ Tạo mới</a>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form action="{{ route('posts.index') }}" method="GET" class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nhập tiêu đề bài viết cần tìm...">
                </div>

                <div class="col-md-4">
                    <select name="sort" class="form-select">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Phổ biến nhất (Lượt xem cao)</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success w-100">Tìm kiếm</button>
                    @if(request('search') || request('sort') == 'popular')
                        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Xóa bộ lọc</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        @forelse ($posts as $post)
            <div class="col-md-12 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h2 class="h5 card-title">
                            <a href="{{ route('posts.show', $post) }}" class="text-decoration-none text-dark fw-bold">
                                {{ $post->title }}
                            </a>
                        </h2>

                        <div class="text-muted small mb-2 d-flex flex-wrap gap-3">
                            <span>✍️ Tác giả: <strong>{{ $post->user->name ?? 'Ẩn danh' }}</strong></span>
                            <span>📅 Đăng ngày: {{ $post->published_at?->format('d/m/Y H:i') ?? 'Chưa xuất bản' }}</span>
                            <span>⏱️ {{ $post->reading_time }}</span> <span>💬 {{ $post->comments_count }} bình luận</span> <span>👁️ {{ number_format($post->views_count) }} lượt xem</span>
                        </div>

                        <p class="card-text text-secondary">
                            {{ Str::limit(strip_tags($post->content), 250, '...') }}
                        </p>

                        <div class="mt-2">
                            @foreach ($post->tags as $tag)
                                <span class="badge bg-info text-dark me-1">#{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted fs-5">Chưa tìm thấy bài viết nào khớp với tiêu đề lựa chọn của bạn.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $posts->links() }}
    </div>
</div>
@endsection