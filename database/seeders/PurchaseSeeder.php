<?php

namespace Database\Seeders;

use App\Models\Fruit;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $suppliers = Supplier::all();

        $data = [
            ['Jeruk Medan', 0, 50, 20000],
            ['Pisang Ambon', 1, 30, 14000],
            ['Apel Fuji', 2, 40, 38000],
            ['Anggur Merah', 2, 20, 75000],
            ['Mangga Harum Manis', 0, 35, 24000],
        ];

        foreach ($data as [$fruitName, $supplierIndex, $qty, $cost]) {
            $fruit = Fruit::where('name', $fruitName)->first();

            Purchase::create([
                'fruit_id' => $fruit->id,
                'supplier_id' => $suppliers[$supplierIndex]->id,
                'user_id' => $admin->id,
                'quantity' => $qty,
                'unit_cost' => $cost,
                'purchased_at' => now()->subDays(rand(1, 14))->toDateString(),
            ]);

            // Tambah stok sesuai jumlah pembelian
            $fruit->increment('stock', $qty);
        }
    }
}
