<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo tài khoản admin cố định dùng để test đăng nhập
        User::create([
            'name'     => 'Admin Blog',
            'email'    => 'admin@phu-xuan-blog.test',
            'password' => bcrypt('password'),
        ]);

        // Tạo thêm 9 người dùng ngẫu nhiên
        User::factory()->count(9)->create();
    }
}