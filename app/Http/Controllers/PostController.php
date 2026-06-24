<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request; // 🌟 BỔ SUNG: Import Request để xử lý Form tìm kiếm và bộ lọc ở index

class PostController extends Controller
{
    /**
     * LAB 2: Hiển thị danh sách bài viết tích hợp Scope + when() thông minh (Đã bỏ Category)
     */
    public function index(Request $request): View
    {
        $posts = Post::query() 
            ->published()                          // Sử dụng Local Scope (chỉ lấy bài đã xuất bản)
            ->with(["user", "tags"])               // Eager loading chống lỗi N+1 Query cực tốt
            ->withCount("comments")                // Tự động đếm số comments tối ưu
            
            // 🔍 Bộ lọc nâng cao dùng when(): Tìm kiếm theo tiêu đề bài viết
            ->when($request->search, function ($q, $search) { 
                $q->where('title', 'like', "%{$search}%"); 
            }) 
            
            // 📊 Bộ lọc nâng cao dùng when(): Sắp xếp theo "Phổ biến nhất" hoặc mặc định "Mới nhất"
            ->when($request->sort === 'popular', function ($q) { 
                $q->popular();                     // Gọi Local Scope Popular sắp xếp theo lượt xem
            }, function ($q) { 
                $q->orderByDesc('published_at');   // Default: Bài viết mới xuất bản xếp lên đầu
            }) 
            
            // Phân trang 10 bài/trang và giữ lại các tham số tìm kiếm trên URL khi bấm qua trang 2, 3...
            ->paginate(10)->withQueryString(); 
     
        return view("posts.index", compact("posts")); 
    }

    /**
     * Hiển thị form tạo bài viết mới
     */
    public function create(): View
    {
        return view('posts.create');
    }

    /**
     * Lưu bài viết mới vào cơ sở dữ liệu (Áp dụng PRG Pattern)
     */
    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        
        // Tự động xử lý sinh Slug từ tiêu đề + chuỗi unique chống trùng lặp
        $data['slug'] = Str::slug($data['title']) . '-' . uniqid();
        
        $data['user_id'] = 1; // Giả định ID của user đang đăng nhập là 1
        $data['status'] = 'published'; 
        $data['views_count'] = 0; 
        
        $post = Post::create($data);
        
        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Bài viết đã được khởi tạo thành công!');
    }

    /**
     * Hiển thị chi tiết một bài viết cụ thể (Route Model Binding)
     */
    public function show(Post $post): View
    {
        // Tăng lượt xem bài viết mỗi lần có user bấm vào xem
        $post->increment('views_count');
        
        return view('posts.show', compact('post'));
    }

    /**
     * Hiển thị form chỉnh sửa bài viết
     */
    public function edit(Post $post): View
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Cập nhật bài viết thông qua Form chỉnh sửa
     */
    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        
        if ($post->title !== $data['title']) {
            $data['slug'] = Str::slug($data['title']) . '-' . uniqid();
        }
        
        $post->update($data);
        
        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Bài viết đã được cập nhật thành công!');
    }

    /**
     * Xóa mềm bài viết (Đưa vào Thùng rác)
     */
    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();
        
        return redirect()
            ->route('posts.index')
            ->with('success', 'Bài viết đã được xóa bỏ thành công!');
    }

    /**
     * LAB 3: Hiển thị danh sách các bài viết đã bị xóa mềm (Thùng rác)
     */
    public function trashed(): View
    {
        $posts = Post::onlyTrashed()->latest('deleted_at')->paginate(10);
        return view('posts.trashed', compact('posts'));
    }

    /**
     * LAB 3: Khôi phục bài viết từ thùng rác về trạng thái bình thường
     */
    public function restore($id): RedirectResponse
    {
        Post::onlyTrashed()->findOrFail($id)->restore();

        return redirect()->route('posts.trashed')
            ->with('success', 'Đã khôi phục bài viết thành công.');
    }
}