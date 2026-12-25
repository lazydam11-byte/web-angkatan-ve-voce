<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'MIPA 1',
            'MIPA 2',
            'MIPA 3',
            'MIPA 4',
            'IPS 1',
            'IPS 2',
            'IPS 3',
            'GURU',
            'EKSKUL',
        ];

        $slugs = array_map(fn($name) => Str::slug($name), $categories);

        // Hapus kategori lama yang tidak ada di daftar baru (media terkait otomatis jadi null)
        Category::whereNotIn('slug', $slugs)->delete();

        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}
