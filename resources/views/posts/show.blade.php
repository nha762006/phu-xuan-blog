@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="container mt-2" style="max-width: 780px; padding: 0;">
    
    {{-- THANH ĐIỀU HƯỚNG BREADCRUMB --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('posts.index') }}" class="text-decoration-none">Danh sách bài viết</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($post->title, 40) }}</li>
        </ol>
    </nav>

    {{-- CHI TIẾT BÀI VIẾT --}}
    <article class="card shadow-sm border-0 overflow-hidden mb-4">
        <div class="card-header d-flex justify-content-between align-items-center py-3 px-4" style="background:#1B2A4A;">
            <h5 class="mb-0 text-white fw-bold">📖 Xem chi tiết bài viết</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-light fw-medium px-3">Sửa</a>
                
                <form method="POST" action="{{ route('posts.destroy', $post) }}"
                      onsubmit="return confirmDelete('{{ addslashes($post->title) }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger fw-medium px-3">Xóa</button>
                </form>
            </div>
        </div>
        
        <div class="card-body p-4 bg-white">
            <h2 class="fw-bold text-dark mb-3">{{ $post->title }}</h2>
            
            <div class="text-muted small border-bottom pb-3 mb-4">
                <span>🗓️ Đăng ngày: {{ $post->created_at->format('d/m/Y H:i') }}</span>
                @if ($post->updated_at != $post->created_at)
                    <span class="ms-3 text-warning fw-medium">
                        • Cập nhật: {{ $post->updated_at->diffForHumans() }}
                    </span>
                @endif
            </div>
            
            <div class="text-dark fs-6 mb-4" style="line-height: 1.8; white-space: pre-wrap;">{{ $post->content }}</div>
            
            {{-- CHÈN VÙNG HIỂN THỊ BÌNH LUẬN (YÊU CẦU LAB 1) --}}
            <hr class="my-4">
            <div class="comments-section mt-4">
                <h5 class="mb-3 fw-bold text-secondary">💬 Bình luận ({{ $post->comments()->count() }})</h5>

                <div class="list-group mt-2">
                    @forelse($post->approvedComments as $comment)
                        <div class="list-group-item list-group-item-action flex-column align-items-start mb-2 rounded shadow-sm border-0 bg-light p-3">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <span class="mb-1 text-primary fw-bold">👉 {{ $comment->user->name }}</span>
                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-0 mt-2 text-dark" style="font-size: 0.95rem;">{{ $comment->body }}</p>
                        </div>
                    @empty
                        <div class="alert alert-light text-muted text-center py-3 border mb-0">
                            Chưa có bình luận nào cho bài viết này.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        
        <div class="card-footer bg-light p-3 text-center border-top">
            <a href="{{ route('posts.index') }}" class="btn btn-sm btn-outline-secondary px-4">
                ← Quay lại danh sách bài viết
            </a>
        </div>
    </article>
</div>
@endsection

@push('scripts')
<script>
    // Tái sử dụng hàm confirm để tăng trải nghiệm an toàn cho UX
    function confirmDelete(title) {
        return confirm('Bạn có chắc chắn muốn xóa bài viết:\n"' + title + '"?');
    }
</script>
@endpush