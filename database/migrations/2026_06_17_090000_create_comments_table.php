<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            // Khóa ngoại liên kết bảng bài viết, xóa bài viết thì tự động xóa hết bình luận đi kèm
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            // Khóa ngoại liên kết bảng người dùng, xóa người dùng thì xóa bình luận của họ
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body'); // Nội dung bình luận
            $table->boolean('is_approved')->default(false); // Trạng thái phê duyệt kiểm duyệt bình luận
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};