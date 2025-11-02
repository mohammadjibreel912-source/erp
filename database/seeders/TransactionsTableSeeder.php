<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\Transaction;

class TransactionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $sale = Sale::first();

        Transaction::create([
            'reference_type' => 'Sale',
            'reference_id' => $sale->id,
            'debit' => $sale->total_amount,
            'credit' => 0,
            'date' => now(),
            'description' => 'Sale transaction for customer',
        ]);
    }
}
