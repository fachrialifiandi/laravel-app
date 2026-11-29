<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Fruit;
use Illuminate\Database\Seeder;

class FruitSeeder extends Seeder
{
    public function run(): void
    {
        $lokal = Category::where('name', 'Buah Lokal')->first();
        $impor = Category::where('name', 'Buah Impor')->first();
        $musiman = Category::where('name', 'Buah Musiman')->first();

        // Stok awal 0; stok bertambah lewat PurchaseSeeder
        $fruits = [
            ['category_id' => $lokal->id, 'name' => 'Jeruk Medan', 'price' => 25000, 'unit' => 'kg'],
            ['category_id' => $lokal->id, 'name' => 'Pisang Ambon', 'price' => 18000, 'unit' => 'sisir'],
            ['category_id' => $impor->id, 'name' => 'Apel Fuji', 'price' => 45000, 'unit' => 'kg'],
            ['category_id' => $impor->id, 'name' => 'Anggur Merah', 'price' => 90000, 'unit' => 'kg'],
            ['category_id' => $musiman->id, 'name' => 'Mangga Harum Manis', 'price' => 30000, 'unit' => 'kg'],
        ];

        foreach ($fruits as $fruit) {
            Fruit::create($fruit);
        }
    }
}
