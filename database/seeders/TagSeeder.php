<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        // Mảng chứa 5 thẻ tag mẫu theo yêu cầu LAB 2
        $tagNames = ['Laravel', 'PHP', 'Backend', 'API', 'Tutorial'];

        foreach ($tagNames as $name) {
            Tag::create([
                'name' => $name,
                'slug' => Str::slug($name)
            ]);
        }
    }
}