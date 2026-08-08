<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            [
                'code' => 'BRG001',
                'name' => 'Laptop ASUS',
                'stock' => 20,
                'unit' => 'Unit',
            ],
            [
                'code' => 'BRG002',
                'name' => 'Mouse Logitech',
                'stock' => 35,
                'unit' => 'Pcs',
            ],
            [
                'code' => 'BRG003',
                'name' => 'Keyboard Mechanical',
                'stock' => 15,
                'unit' => 'Pcs',
            ],
            [
                'code' => 'BRG004',
                'name' => 'Monitor LG',
                'stock' => 10,
                'unit' => 'Unit',
            ],
            [
                'code' => 'BRG005',
                'name' => 'Printer Epson',
                'stock' => 5,
                'unit' => 'Unit',
            ],
        ]);
    }
}