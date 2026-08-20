<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([[
            'sub_category' => 'Ring',
            'serial_no' => 100001,
            'description' => 'Cincin Emas',
            'carat' => '18K - 875',
        ], [
            'sub_category' => 'Bracelet',
            'serial_no' => 100002,
            'description' => 'Gelang Emas',
            'carat' => '18K - 870',
        ], [
            'sub_category' => 'Necklace',
            'serial_no' => 100003,
            'description' => 'Kalung Emas',
            'carat' => '24K - 999',
        ]]);
    }
}
