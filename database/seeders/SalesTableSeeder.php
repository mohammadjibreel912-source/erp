<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Sale;

class SalesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
    {
        $customer = Customer::first();

        Sale::create([
            'customer_id' => $customer->id,
            'total_amount' => 250,
            'date' => now(),
        ]);
    }
}
