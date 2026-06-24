<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Chạy đổ dữ liệu mẫu cho bài viết và liên kết tags hệ thống
     */
    public function run(): void
    {
        // 1. Tạo 70 bài viết ở trạng thái đã xuất bản
        Post::factory()->published()->count(70)->create();

        // 2. Tạo 20 bài viết nháp 
        Post::factory()->draft()->count(20)->create();

        // 3. Tạo 10 bài viết nổi bật có lượt xem cao ngẫu nhiên (views_count)
        Post::factory()->published()->count(10)->create([
            'views_count' => rand(10000, 50000),
        ]);

        // 4. Vòng lặp quét qua từng bài viết để đính kèm từ 1 đến 4 thẻ Tag ngẫu nhiên vào bảng trung gian
        Post::all()->each(function ($post) {
            $tagIds = Tag::inRandomOrder()->limit(rand(1, 4))->pluck('id');
            $post->tags()->sync($tagIds);
        });
    }
}