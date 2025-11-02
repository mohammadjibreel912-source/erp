<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run()
    {
        Product::create(['name' => 'Product A', 'sku' => 'PROD001', 'price' => 100, 'quantity' => 50]);
        Product::create(['name' => 'Product B', 'sku' => 'PROD002', 'price' => 150, 'quantity' => 30]);
    }
}
