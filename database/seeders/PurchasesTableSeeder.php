<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;
use App\Models\Purchase;

class PurchasesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
    {
        $supplier = Supplier::first();

        Purchase::create([
            'supplier_id' => $supplier->id,
            'total_amount' => 300,
            'date' => now(),
        ]);
    }
}
