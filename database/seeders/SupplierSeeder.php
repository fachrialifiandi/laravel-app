<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['name' => 'CV Tani Makmur', 'phone' => '081234567801', 'address' => 'Lembang, Bandung Barat'],
            ['name' => 'UD Buah Segar', 'phone' => '081234567802', 'address' => 'Pasar Induk Caringin, Bandung'],
            ['name' => 'PT Impor Nusantara', 'phone' => '081234567803', 'address' => 'Jakarta'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
