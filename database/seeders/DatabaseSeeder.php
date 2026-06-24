<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Điều phối các Seeder thành phần theo đúng thứ tự ràng buộc khóa ngoại
     */
    public function run(): void
    {
        // 1. Tạo tài khoản người dùng trước (Vì bài viết Posts bắt buộc phải có user_id)
        $this->call(UserSeeder::class);

        // 2. Tạo danh mục bài viết (Vì bài viết Posts cần liên kết với category_id)
        $this->call(CategorySeeder::class);

        // 3. Tạo các thẻ Tags hệ thống (Để bài viết Posts có sẵn dữ liệu liên kết bảng trung gian post_tag)
        $this->call(TagSeeder::class);

        // 4. Tạo các bài viết mẫu (Khi này đã có sẵn đầy đủ Users, Categories và Tags hợp lệ)
        $this->call(PostSeeder::class);

        // 5. Tạo danh sách bình luận cuối cùng (Vì dữ liệu cần đính kèm chính xác vào post_id và user_id)
        $this->call(CommentSeeder::class);
    }
}