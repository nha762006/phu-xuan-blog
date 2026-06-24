<?php

namespace Database\Seeders;

use App\Models\Comment;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        // Sinh ngẫu nhiên 150 bình luận gán ngẫu nhiên vào các bài viết mẫu
        Comment::factory()->count(150)->create();
    }
}