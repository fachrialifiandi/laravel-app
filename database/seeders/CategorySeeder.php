<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Buah Lokal', 'description' => 'Buah produksi dalam negeri'],
            ['name' => 'Buah Impor', 'description' => 'Buah dari luar negeri'],
            ['name' => 'Buah Musiman', 'description' => 'Buah yang tersedia pada musim tertentu'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
