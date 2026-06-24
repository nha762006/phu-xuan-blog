<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        {{-- Logo / Brand --}}
        <a class="navbar-brand fw-bold" href="{{ route('posts.index') }}">📝 Phú Xuân Blog</a>
  
        {{-- Nút hamburger cho mobile --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
  
        {{-- Menu items --}}
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('posts.index') }}">🏠 Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('posts.index') }}">📰 Bài viết</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('posts.create') }}">✏ Viết bài</a>
                </li>
            </ul>
        </div>
    </div>
</nav>