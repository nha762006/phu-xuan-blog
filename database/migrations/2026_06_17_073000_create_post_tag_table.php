<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('post_tag', function (Blueprint $table) {
        // Thiết lập các khóa ngoại liên kết đồng bộ CASCADE
        $table->foreignId('post_id')->constrained()->onDelete('cascade');
        $table->foreignId('tag_id')->constrained()->onDelete('cascade');
        
        // Khóa chính kép (Primary Composite Key) để chặn trùng lặp liên kết
        $table->primary(['post_id', 'tag_id']);
    });
}

public function down(): void
{
    Schema::dropIfExists('post_tag');
}
};
