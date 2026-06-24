<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use HasFactory;

    // Cho phép nạp dữ liệu hàng loạt cho các trường này
    protected $fillable = ['post_id', 'user_id', 'body', 'is_approved'];

    /**
     * Mối quan hệ: Một bình luận thuộc về một Bài viết cụ thể
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * Mối quan hệ: Một bình luận được viết bởi một Người dùng cụ thể
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}