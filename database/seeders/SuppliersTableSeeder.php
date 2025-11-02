<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SuppliersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run()
    {
        Supplier::create(['name' => 'Supplier One', 'email' => 'supplier1@example.com', 'phone' => '111222333']);
        Supplier::create(['name' => 'Supplier Two', 'email' => 'supplier2@example.com', 'phone' => '444555666']);
    }
}
