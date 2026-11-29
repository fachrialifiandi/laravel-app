<?php

namespace Database\Seeders;

use App\Models\Fruit;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $kasir = User::where('role', 'kasir')->first();

        // [nama buah, jumlah terjual]
        $data = [
            ['Jeruk Medan', 10],
            ['Pisang Ambon', 5],
            ['Apel Fuji', 8],
            ['Anggur Merah', 4],
            ['Mangga Harum Manis', 7],
        ];

        foreach ($data as [$fruitName, $qty]) {
            $fruit = Fruit::where('name', $fruitName)->first();

            // Lewati kalau stok tidak cukup (sama seperti validasi di controller)
            if ($fruit->stock < $qty) {
                continue;
            }

            Sale::create([
                'fruit_id' => $fruit->id,
                'user_id' => $kasir->id,
                'quantity' => $qty,
                'unit_price' => $fruit->price,
                'sold_at' => now()->subDays(rand(0, 7))->toDateString(),
            ]);

            // Kurangi stok sesuai jumlah penjualan
            $fruit->decrement('stock', $qty);
        }
    }
}
