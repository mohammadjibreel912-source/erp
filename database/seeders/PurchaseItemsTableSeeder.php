<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\PurchaseItem;


class PurchaseItemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run()
    {
        $purchase = Purchase::first();
        $product = Product::first();

        PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'product_id' => $product->id,
            'quantity' => 5,
            'cost' => $product->price,
        ]);
    }
}
