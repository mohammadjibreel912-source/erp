<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run()
    {
        Customer::create(['name' => 'Customer One', 'email' => 'customer1@example.com', 'phone' => '123456789', 'address' => 'Amman']);
        Customer::create(['name' => 'Customer Two', 'email' => 'customer2@example.com', 'phone' => '987654321', 'address' => 'Irbid']);
    }

}
