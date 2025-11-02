<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\Product;
use App\Models\SaleItem;

class SaleItemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run()
    {
        $sale = Sale::first();
        $product = Product::first();

        SaleItem::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => $product->price,
        ]);
    }
}
