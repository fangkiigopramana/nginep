<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Kos Putra',
            'Kos Putri',
            'Kos Campur',
            'Kos Eksklusif',
            'Kos Harian',
            'Kos Bulanan',
            'Kos Tahunan',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => Str::slug($category)],
                [
                    'name'  => $category,
                    'image' => null, // bisa diisi icon/image kategori
                ]
            );
        }
    }
}
