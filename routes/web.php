<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

// Vào trang chủ tự động chuyển hướng đến danh sách bài viết
Route::get('/', function () {
    return redirect()->route('posts.index');
});

// Khai báo bộ Route chuẩn quản lý bài viết
// Cấu hình Thùng rác - Đặt TRƯỚC Route::resource
Route::get('/posts/trashed', [PostController::class, 'trashed'])->name('posts.trashed');
Route::patch('/posts/{id}/restore', [PostController::class, 'restore'])->name('posts.restore');

Route::resource('posts', PostController::class);