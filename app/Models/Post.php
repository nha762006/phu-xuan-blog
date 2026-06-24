<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 
use Illuminate\Database\Eloquent\Relations\HasMany; 
use Illuminate\Database\Eloquent\Relations\BelongsToMany; 
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder; // 🌟 QUAN TRỌNG: Import lớp Builder cho các Scope
use Illuminate\Database\Eloquent\Casts\Attribute; // 🌟 QUAN TRỌNG: Import để làm Accessor

class Post extends Model
{
    use HasFactory, SoftDeletes; 

    protected $fillable = [
        'title',
        'slug',
        'content',
        'user_id',
        'thumbnail',
        'status',
        'views_count',
        'published_at',
        'is_featured'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured'  => 'boolean',
        'views_count'  => 'integer',
    ];

    // =======================================================
    // LAB 2: ── Local Scopes ────────────────────────────────
    // =======================================================

    /**
     * Scope: Chỉ lấy những bài viết đã được xuất bản công khai
     */
    public function scopePublished(Builder $query): Builder 
    { 
        return $query->where('status', 'published') 
                     ->whereNotNull('published_at') 
                     ->where('published_at', '<=', now()); 
    } 

    /**
     * Scope: Sắp xếp các bài viết theo lượt xem giảm dần (Phổ biến nhất)
     */
    public function scopePopular(Builder $query): Builder 
    { 
        return $query->orderByDesc('views_count'); // Đồng bộ theo cột views_count trong DB của bạn
    } 

    /**
     * Scope: Bài viết gần đây trong số ngày chỉ định (mặc định 7 ngày)
     */
    public function scopeRecent(Builder $query, int $days = 7): Builder 
    { 
        return $query->where('published_at', '>=', now()->subDays($days)); 
    } 

    // =======================================================
    // LAB 2: ── Accessor (Thuộc tính ảo) ────────────────────
    // =======================================================

    /**
     * Accessor: Tự động tính toán thời gian đọc ước tính dựa trên nội dung bài viết (200 từ/phút)
     * Cách gọi ngoài View: $post->reading_time
     */
    protected function readingTime(): Attribute 
    { 
        return Attribute::make( 
            get: fn () => max(1, (int) ceil(str_word_count(strip_tags($this->content)) / 200)) . " phút đọc", 
        ); 
    } 

    // =======================================================
    // ── Relationships (Các mối quan hệ) ────────────────────
    // =======================================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->where('is_approved', true);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
}