<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    /**
     * Định nghĩa cấu trúc dữ liệu mẫu chuẩn xác cho bảng posts (Đã loại bỏ excerpt)
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(rand(4, 8));

        return [
            'title'        => rtrim($title, '.'),
            'slug'         => Str::slug($title) . '-' . $this->faker->unique()->numberBetween(1, 99999),
            'content'      => implode("\n\n", $this->faker->paragraphs(rand(3, 6))),
            // 🌟 ĐÃ XÓA CỘT EXCERPT Ở ĐÂY ĐỂ TRÁNH LỖI UNKNOWN COLUMN
            'user_id'      => User::inRandomOrder()->first()->id ?? 1,
            'status'       => $this->faker->randomElement(['draft', 'published', 'published', 'published']),
            'published_at' => $this->faker->optional(0.75)->dateTimeBetween('-1 year', 'now'),
            'views_count'  => $this->faker->numberBetween(0, 50000), // Khớp chuẩn xác views_count của Lab 3
        ];
    }

    // State cấu hình trạng thái đã xuất bản
    public function published(): static
    {
        return $this->state(fn (array $attr) => [
            'status'       => 'published',
            'published_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ]);
    }

    // State cấu hình bài viết nháp
    public function draft(): static
    {
        return $this->state(fn (array $attr) => [
            'status'       => 'draft',
            'published_at' => null,
        ]);
    }
}